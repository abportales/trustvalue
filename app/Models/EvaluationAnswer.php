<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class EvaluationAnswer extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['user'];

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    static function storeModel(array $data, int $user_id, string $title)
    {
        return DB::transaction(function () use ($data, $user_id, $title) {
            $iterator = 0;
            $evaluation_answers = collect();
            $evaluation_questions = Evaluation::find($data['evaluation_id'])->evaluation_questions();
            if ($evaluation_questions->count() != count($data['answer'])) {
                ErrorRequest::genericErrors(["No enviaste todas las respuestas de la evaluación, (deberían ser {$evaluation_questions->count()})"], $title);
            }
            $evaluation_questions->each(function ($evaluation_question) use (&$iterator, &$evaluation_answers, $data, $user_id, $title) {
                //verificamos que esa respuesta no exista
                $exists = EvaluationAnswer::where([['user_id', $user_id], ['evaluation_question_id', $evaluation_question->id]])->first();
                if (isset($exists)) {
                    ErrorRequest::genericErrors(["Ya has contestado la evaluación {$evaluation_question->evaluation->title}"], $title);
                }
                $evaluation_answer = EvaluationAnswer::create([
                    'user_id' => $user_id,
                    'answer' => $data['answer'][$iterator],
                    'evaluation_question_id' => $evaluation_question->id,
                ]);
                $evaluation_answers->add($evaluation_answer);
                $iterator++;
            });
            return $evaluation_answers;
        }, 3);
    }

    /**
     * ATTRIBUTES
     */

    /**
     * https://laravel.com/docs/9.x/eloquent-mutators#defining-a-mutator
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function answer(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => strtolower($value)
        );
    }

    /**
     * Get the user that owns the EvaluationAnswer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the evaluation_question that owns the EvaluationAnswer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function evaluation_question(): BelongsTo
    {
        return $this->belongsTo(EvaluationQuestion::class);
    }
}
