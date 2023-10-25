<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationQuestion extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['evaluation_id', 'employee_answer'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * provoca error al extraer data, al parecer se cicla porque en su 
     * relacion tambien mandamos llamar a este modelo 
     * Error en: index, show, update y delete
     */
    // protected $with = ['evaluation']; 

    /**
     * detonar eventos
     */
    // protected $dispatchesEvents = [
    // 'created' => SurveyCreated::class, los detonamos desde los métodos.
    // 'updated' => SurveyUpdated::class,
    // 'deleted' => SurveyDeleted::class,
    // ];

    /**
     * por medio del titulo encontraremos a todas las evaluaciones y les asignaremos la pregunta que se ha creado
     */
    static function storeModel(array $data)
    {
        $questions = collect();
        //->without('evaluation_questions', 'receiver_user')
        // Evaluation::where('title', 'LIKE', $data['evaluation_title'])->each(function ($evaluation) use ($data, &$questions) {
        $evaluations_ids = Evaluation::where('title', 'LIKE', $data['evaluation_title'])->pluck('id');
        foreach ($evaluations_ids as $id) {
            $question = new EvaluationQuestion($data);
            $question->evaluation_id = $id;
            $question->save();
            $questions->add($question);
        }
        return $questions;
    }


    /**
     * ATTRIBUTES
     */

    /**
     * https://laravel.com/docs/9.x/eloquent-mutators#defining-a-mutator
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function employeeAnswer(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => strtolower($value)
        );
    }

    protected function correctAnswer(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => strtolower($value)
        );
    }

    /**
     * Get the evaluation that owns the EvaluationQuestion
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }
}
