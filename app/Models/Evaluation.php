<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['evaluation_questions', 'receiver_user'];

    protected $guarded = ['receiver_user_id'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'application_date' => 'datetime:Y-m-d',
    ];

    /**
     * detonar eventos
     */
    protected $dispatchesEvents = [
        // 'created' => SurveyCreated::class, los detonamos desde los métodos.
        // 'updated' => SurveyUpdated::class,
        // 'deleted' => SurveyDeleted::class,
    ];

    /**
     * Si el usuario logeado es un empleado mostrara todas las encuestas que tiene y puede contestar, si es un admin
     * mostrara todas las encuestas de todos los empleados
     */
    static function indexModel(User $user)
    {
        if ($user->isAdmin) {
            return Evaluation::paginate(50);
        } else {
            $notAnsweredEvaluations = collect();
            $user->evaluations()->each(function ($evaluation) use (&$notAnsweredEvaluations) {
                if (!$evaluation->isAnswered()) {
                    $notAnsweredEvaluations->add($evaluation);
                }
            });
            return $notAnsweredEvaluations->paginate(50);
        }
    }

    /**
     * Debemos tener en cuenta que cada usuario podra contestar la evaluacion que le fue enviada, cada empleado
     * necesita una evaluacion personal, por eso se crea dicha evaluacion con las preguntas, para que cada usuario
     * pueda responderla.
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $evaluations = [];
            foreach ($data['receiver_user_id'] as $user_id) {
                $evaluation = new Evaluation($data);
                $evaluation->receiver_user_id = $user_id;
                $evaluation->save();
                $evaluations[] = $evaluation;
            }
            return $evaluations;
        }, 3);
    }

    /**
     * Actualizamos la información de un registro 
     */
    function updateModel(array $data)
    {
        $this->fill($data);
        if (array_key_exists('receiver_user_id', $data)) {
            $this->receiver_user_id = $data['receiver_user_id'];
        }
        $this->save();
        return $this->fresh();
    }

    /**
     * Verifica que todas las respuestas de la evaluación estan contestadas
     */
    private function isAnswered(): bool
    {
        if (is_null($this->evaluation)) return false;
        foreach ($this->questions as $question) {
            if (is_null($question->employee_answer)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get the receiver_user that owns the Evaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function receiver_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id', 'id');
    }

    /**
     * Get all of the evaluation_questions for the Evaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function evaluation_questions(): HasMany
    {
        return $this->hasMany(EvaluationQuestion::class);
    }
}
