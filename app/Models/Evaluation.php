<?php

namespace App\Models;

use App\Custom\Queries;
use App\Events\EvaluationCreated;
use App\Events\EvaluationDeleted;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['evaluation_questions'];

    protected $guarded = ['receiver_user_id'];

    protected $hidden = [
        'deleted_at',
    ];

    protected $casts = [
        'application_date' => 'datetime:Y-m-d',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * Si el usuario logeado es un empleado mostrara todas las encuestas que tiene y puede contestar, si es un admin
     * mostrara todas las encuestas de todos los empleados con los filtros especificados
     */
    static function indexModel(array $data, User $user)
    {
        $paginate = $data['paginate'] ?? 50;
        if ($user->isAdmin) {
            if (array_key_exists('missings', $data)) {
                $missingsEvaluations = collect();
                User::with('evaluations', 'evaluations.users')->has('evaluations')
                    ->each(function ($user) use ($missingsEvaluations, $data) {
                        foreach ($user->evaluations as $evaluation) {
                            if ($data['missings'] == 1 && !$evaluation->isAnswered($user)) {
                                $missingsEvaluations->add($evaluation);
                            } else if ($data['missings'] == 0 && $evaluation->isAnswered($user)) {
                                $missingsEvaluations->add($evaluation);
                            }
                        }
                    });
                return $missingsEvaluations->paginate($paginate);
            }
            $query = (new Evaluation())->newQuery();
            if (array_key_exists('brand_id', $data)) {
                $ids = self::getAllUsersRelatedWithThisBrand($data['brand_id']);
                $query->whereIn('id', $ids);
            }
            if (array_key_exists('user_id', $data)) {
                $evaluation_ids_with_user_id = Evaluation::join('evaluation_user', 'evaluation_user.evaluation_id', '=', 'evaluations.id')
                    ->join('users', 'evaluation_user.user_id', '=', 'users.id')
                    ->where('users.id', $data['user_id'])
                    ->pluck('evaluations.id')
                    ->toArray();
                $query->whereIn('id', $evaluation_ids_with_user_id);
            }
            Queries::betweenDates($query, $data, 'application_date');
            return $query->paginate($paginate);
        } else {
            $notAnsweredEvaluations = collect();
            foreach ($user->evaluations as $evaluation) {
                if (!$evaluation->isAnswered($user)) {
                    $notAnsweredEvaluations->add($evaluation);
                }
            }
            return $notAnsweredEvaluations->paginate($paginate);
        }
    }

    /**
     * Generamos una situacion donde muchas evaluaciones tendran muchos usuarios y viceversa, 
     * v24.03.03
     * Ahora recibe todas las preguntas pertenecientes a la evaluacion, creamos la evaluacion 
     * y le asignamos el id a cada pregunta.
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $receiverUserIds = $data['receiver_user_id'];
            unset($data['receiver_user_id']);
            $questions = data_get($data, 'questions');
            unset($data['questions']);
            $evaluation = Evaluation::create($data);
            $evaluation->users()->attach($receiverUserIds);
            $evaluation->users()->each(function ($user) use ($evaluation) {
                if (config('constants.broadcast.active')) { //evitar fallos en la emision de notificaciones
                    broadcast(new EvaluationCreated($evaluation, $user->id));
                }
            });
            $db_questions = [];
            foreach ($questions as $question) {
                $question['evaluation_id'] = $evaluation->id;
                $db_questions[] = EvaluationQuestion::create($question);
            }
            $evaluation['questions'] = $db_questions;
            return $evaluation;
        }, 2);
    }


    /**
     * elimina todo lo relacionado con la evaluacion.
     */
    function deleteModel()
    {
        $this->evaluation_questions()->each(function ($evaluation_question) {
            $evaluation_question->evaluation_answers()->delete();
        });
        $this->evaluation_questions()->delete();
        $this->users()->each(function ($user) {
            if (config('constants.broadcast.active')) { //evitar fallos en la emision de notificaciones
                broadcast(new EvaluationDeleted($this, $user->id));
            }
        });
        $this->users()->detach();
        $this->delete();
    }

    /**
     * Verifica que todas las preguntas de la evaluación estan contestadas
     * obtenemos  y comparamos las respuestas que ha hecho el usuario, con las preguntas
     * de la evaluacion que recibio, si son iguales es porque ya la contesto, y no deberia ver esa evaluacion
     * si no tiene ninguna respuesta de esa evaluacion o le falta alguna, se le mostrara esa evaluacion.
     */
    private function isAnswered(User $user): bool
    {
        //si no tiene ninguna pregunta, es obvio que no la ha contestado, regresamos directamente el false.
        if ($this->evaluation_questions->isEmpty()) return false;
        $answered_question_ids = [];
        $evaluation_questions_ids = $this->evaluation_questions()->pluck('id')->toArray();
        $user->evaluation_answers()->each(function ($evaluation_answer) use (&$answered_question_ids) {
            $answered_question_ids[] = $evaluation_answer->evaluation_question_id;
        });
        /** intersec nos retorna el numero de elementos que existen en ambos arreglos, 
         * pero el usuario puede tener contestadas muchas evaluaciones, entonces al hacer el intersec nos regresaria
         * el arreglo actual de la evaluacion que estamos analizando y si esa cuenta de elementos es la misma
         * es porque ya la contesto
         */
        $intersects = array_intersect($evaluation_questions_ids, $answered_question_ids);
        return count($intersects) == count($evaluation_questions_ids) ? true : false;
    }

    /**
     * se hacen 3 consultas basadas en los 3 tipos de usuarios que existen, se unifican y se mandan los ids de estos
     * para despues ser filtrados.
     */
    static function getAllUsersRelatedWithThisBrand(int $id): array
    {
        $evaluation_ids_with_user_id = collect();
        $evaluation_ids_with_user_id->add(Evaluation::join('evaluation_user', 'evaluation_user.evaluation_id', '=', 'evaluations.id')
            ->join('users', 'evaluation_user.user_id', '=', 'users.id')
            ->join('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id')
            ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
            ->join('brands', 'brands.id', '=', 'regions.brand_id')
            ->where('brands.id', $id)
            ->pluck('evaluations.id'));

        $evaluation_ids_with_user_id->add(Evaluation::join('evaluation_user', 'evaluation_user.evaluation_id', '=', 'evaluations.id')
            ->join('users', 'evaluation_user.user_id', '=', 'users.id')
            ->join('regions', 'regions.id', '=', 'users.region_id')
            ->join('brands', 'brands.id', '=', 'regions.brand_id')
            ->where('brands.id', $id)
            ->pluck('evaluations.id'));

        $evaluation_ids_with_user_id->add(Evaluation::join('evaluation_user', 'evaluation_user.evaluation_id', '=', 'evaluations.id')
            ->join('users', 'evaluation_user.user_id', '=', 'users.id')
            ->join('brands', 'brands.id', '=', 'users.brand_id')
            ->where('brands.id', $id)
            ->pluck('evaluations.id'));
        return $evaluation_ids_with_user_id->collapse()->toArray();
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

    /**
     * The users that belong to the Evaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
