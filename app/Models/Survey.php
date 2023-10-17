<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Survey extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['questions'];

    protected $fillable = ['name'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
// hacer el ciclo para crear n encuestas igual a los n usuarios, porq cada empleado debe tener una encuesta
//  del conjunto que se crea
    /**
     * Asociamos los empleados que recibiran estas encuentas, crea todas las preguntas, 
     * las asocia a esta encuesta y crea sus relaciones para consultas mas optimas
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $survey = Survey::create($data);
            $survey->users()->attach($data['receiver_user_id']);
            foreach ($data['question'] as $data_question) {
                $question = new Question($data_question);
                $question->survey_id = $survey->id;
                $question->save();
            }
            $survey->questions;
            return $survey;
        }, 3);
    }

    /**
     * The users that belong to the Survey
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class); //, 'role_user_table', 'user_id', 'role_id');
    }

    /**
     * Get all of the questions for the Survey
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
