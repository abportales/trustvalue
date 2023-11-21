<?php

namespace App\Models;

use App\Custom\Queries;
use App\Events\SurveyCreated;
use App\Events\SurveyDeleted;
use App\Events\SurveyUpdated;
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
        'deleted_at',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * Si el usuario logeado es un empleado mostrara todas las encuestas que tiene y puede contestar, si es un admin
     * mostrara todas las encuestas de todos los empleados
     */
    static function indexModel(array $data, User $user)
    {
        $paginate = $data['paginate'] ?? 50;
        if ($user->isAdmin) {
            if (array_key_exists('missings', $data)) {
                $missingsSurveys = collect();
                User::with('surveys', 'surveys.users')->has('surveys')
                    ->each(function ($user) use ($missingsSurveys, $data) {
                        foreach ($user->surveys as $survey) {
                            if ($data['missings'] == 1 && !$survey->isAnswered($user)) {
                                $missingsSurveys->add($survey);
                            } else if ($data['missings'] == 0 && $survey->isAnswered($user)) {
                                $missingsSurveys->add($survey);
                            }
                        }
                    });
                return $missingsSurveys->paginate($paginate);
            }
            $query = (new Survey())->newQuery();
            if (array_key_exists('brand_id', $data)) {
                $ids = self::getAllUsersRelatedWithThisBrand($data['brand_id']);
                $query->whereIn('id', $ids);
            }
            if (array_key_exists('user_id', $data)) {
                $survey_ids_with_user_id = Survey::join('survey_user', 'survey_user.survey_id', '=', 'surveys.id')
                    ->join('users', 'survey_user.user_id', '=', 'users.id')
                    ->where('users.id', $data['user_id'])
                    ->pluck('surveys.id')
                    ->toArray();
                $query->whereIn('id', $survey_ids_with_user_id);
            }
            Queries::betweenDates($query, $data, 'updated_at');
            return $query->paginate($paginate);
        } else {
            $notAnsweredSurveys = collect();
            foreach ($user->surveys as $survey) {
                if (!$survey->isAnswered($user)) {
                    $notAnsweredSurveys->add($survey);
                }
            }
            return $notAnsweredSurveys->paginate($paginate);
        }
    }

    /**
     * Se tendra una tabla muchos a muchos entre users y encuestas, con esto tenemos la integridad que todos tendran 
     * la misma, y la tabla cambiante sera donde se guarden unicamente las respuestas
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $survey = Survey::create($data);
            foreach ($data['question'] as $data_question) {
                $question = new Question($data_question);
                $question->survey_id = $survey->id;
                $question->save();
            }
            $survey->questions;
            $survey->users()->attach($data['receiver_user_id']);
            //emitimos la notificacion para cada empleado
            $survey->users()->each(function ($user) use ($survey) {
                broadcast(new SurveyCreated($survey, $user->id));
            });
            return $survey;
        }, 2);
    }

    /**
     * En este caso solo podremos modificar el nombre y se notificara a todos los empleados
     */
    function updateModel(array $data)
    {
        $this->update($data);
        $this->users()->each(function ($user) {
            broadcast(new SurveyUpdated($this, $user->id));
        });
        return $this;
    }

    /**
     * elimina todo lo relacionado con la encuesta.
     */
    function deleteModel()
    {
        $this->questions()->each(function ($question) {
            $question->survey_answers()->delete();
        });
        $this->questions()->delete();
        $this->users()->each(function ($user) {
            broadcast(new SurveyDeleted($this, $user->id));
        });
        $this->users()->detach();
        $this->delete();
    }

    /**
     * Verifica que todas las preguntas de la encuesta estan contestadas
     * obtenemos  y comparamos las respuestas que ha hecho el usuario, con las preguntas
     * de la encuesta que recibio, si son iguales es porque ya la contesto, y no deberia ver esa encuesta
     * si no tiene ninguna respuesta de esa encuesta o le falta alguna, se le mostrara esa encuesta.
     */
    private function isAnswered(User $user): bool
    {
        //si no tiene ninguna pregunta, es obvio que no la ha contestado, regresamos directamente el false.
        if ($this->questions->isEmpty()) return false;
        $answered_question_ids = [];
        $questions_ids = $this->questions()->pluck('id')->toArray();
        $user->survey_answers()->each(function ($survey_answer) use (&$answered_question_ids) {
            $answered_question_ids[] = $survey_answer->question_id;
        });
        /** intersec nos retorna el numero de elementos que existen en ambos arreglos, 
         * pero el usuario puede tener contestadas muchas evaluaciones, entonces al hacer el intersec nos regresaria
         * el arreglo actual de la evaluacion que estamos analizando y si esa cuenta de elementos es la misma
         * es porque ya la contesto
         */
        $intersects = array_intersect($questions_ids, $answered_question_ids);
        return count($intersects) == count($questions_ids) ? true : false;
    }

    /**
     * se hacen 3 consultas basadas en los 3 tipos de usuarios que existen, se unifican y se mandan los ids de estos
     * para despues ser filtrados.
     */
    static function getAllUsersRelatedWithThisBrand(int $id): array
    {
        $survey_ids_with_user_id = collect();
        $survey_ids_with_user_id->add(Survey::join('survey_user', 'survey_user.survey_id', '=', 'surveys.id')
            ->join('users', 'survey_user.user_id', '=', 'users.id')
            ->join('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id')
            ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
            ->join('brands', 'brands.id', '=', 'regions.brand_id')
            ->where('brands.id', $id)
            ->pluck('surveys.id'));

        $survey_ids_with_user_id->add(Survey::join('survey_user', 'survey_user.survey_id', '=', 'surveys.id')
            ->join('users', 'survey_user.user_id', '=', 'users.id')
            ->join('regions', 'regions.id', '=', 'users.region_id')
            ->join('brands', 'brands.id', '=', 'regions.brand_id')
            ->where('brands.id', $id)
            ->pluck('surveys.id'));

        $survey_ids_with_user_id->add(Survey::join('survey_user', 'survey_user.survey_id', '=', 'surveys.id')
            ->join('users', 'survey_user.user_id', '=', 'users.id')
            ->join('brands', 'brands.id', '=', 'users.brand_id')
            ->where('brands.id', $id)
            ->pluck('surveys.id'));
        return $survey_ids_with_user_id->collapse()->toArray();
    }

    /**
     * The users that belong to the Survey
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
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
