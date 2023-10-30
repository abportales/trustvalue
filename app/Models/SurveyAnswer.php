<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class SurveyAnswer extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'boolean' => 'boolean'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
        'boolean',
        'quantity'
    ];

    protected $with = ['user'];

    protected $appends = ['answer'];

    /**
     * Verifica las respuestas enviadas para saber donde se almacenaran, si en boolean o en quantity
     * y retorna todas las respuestas.
     */
    static function storeModel(array $data, int $user_id, string $title)
    {
        return DB::transaction(function () use ($data, $user_id, $title) {
            $iterator = 0;
            $survey_answers = collect();
            $survey_questions = Survey::find($data['survey_id'])->questions();
            if ($survey_questions->count() != count($data['answer'])) {
                ErrorRequest::genericErrors(["No enviaste todas las respuestas de la encuesta, (deberían ser {$survey_questions->count()} respuestas)."], $title);
            }
            $survey_questions->each(function ($survey_question) use (&$iterator, &$survey_answers, $data, $user_id, $title) {
                if ($survey_question->is_boolean) {
                    if ($data['answer'][$iterator] != 1 && $data['answer'][$iterator] != 0) {
                        ErrorRequest::genericErrors(["La pregunta [{$iterator}] {$survey_question->name} espera un valor booleano (1|0)."], $title);
                    }
                }
                //verificamos que esa respuesta no exista
                $exists = SurveyAnswer::where([['user_id', $user_id], ['question_id', $survey_question->id]])->first();
                if (isset($exists)) {
                    ErrorRequest::genericErrors(["Ya has contestado la encuesta {$survey_question->survey->name}"], $title);
                }
                $survey_answer = new SurveyAnswer([
                    'question_id' => $survey_question->id,
                    'user_id' => $user_id,
                ]);
                ($survey_question->is_boolean)
                    ? $survey_answer->boolean = $data['answer'][$iterator]
                    : $survey_answer->quantity = $data['answer'][$iterator];
                $survey_answer->save();
                $survey_answers->add($survey_answer);
                $iterator++;
            });
            return $survey_answers;
        }, 3);
    }

    /**
     * Atributos
     */
    protected function answer(): Attribute
    {
        return new Attribute(
            get: fn () => $this->boolean ?? $this->quantity
        );
    }

    /**
     * Get the question that owns the SurveyAnswer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Get the user that owns the SurveyAnswer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
