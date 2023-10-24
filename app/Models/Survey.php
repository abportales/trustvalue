<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Events\SurveyCreated;
use App\Events\SurveyDeleted;
use App\Events\SurveyUpdated;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Survey extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['questions', 'receiver_user'];

    protected $fillable = ['name'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * detonar eventos
     */
    protected $dispatchesEvents = [
        // 'created' => SurveyCreated::class, los detonamos desde los métodos.
        // 'updated' => SurveyUpdated::class,
        'deleted' => SurveyDeleted::class,
    ];

    /**
     * Si el usuario logeado es un empleado mostrara todas las encuestas que tiene y puede contestar, si es un admin
     * mostrara todas las encuestas de todos los empleados
     */
    static function indexModel(User $user)
    {
        if ($user->isAdmin) {
            return Survey::paginate(50);
        } else {
            $notAnsweredSurveys = collect();
            $user->surveys()->each(function ($survey) use (&$notAnsweredSurveys) {
                if (!$survey->isAnswered()) {
                    $notAnsweredSurveys->add($survey);
                }
            });
            return $notAnsweredSurveys->paginate(50);
        }
    }

    /**
     * Debemos tener en cuenta que cada usuario podra contestar la encuesta que le fue enviada, cada empleado
     * necesita una encuesta personal, por eso se crea dicha encuesta con las preguntas, para que cada usuario
     * pueda responderla.
     */
    static function storeModel(array $data)
    {
        return DB::transaction(function () use ($data) {
            $surveys = [];
            foreach ($data['receiver_user_id'] as $user_id) {
                $survey = Survey::create($data);
                foreach ($data['question'] as $data_question) {
                    $question = new Question($data_question);
                    $question->survey_id = $survey->id;
                    $question->save();
                }
                $survey->receiver_user_id = $user_id;
                $survey->save();
                $survey->questions;
                $surveys[] = $survey;
                broadcast(new SurveyCreated($survey));
            }
            return $surveys;
        }, 3);
    }

    /**
     * En este caso solo podremos modificar el nombre y el usuario al que va dirigido  
     */
    function updateModel(array $data)
    {
        $this->fill($data);
        if (array_key_exists('receiver_user_id', $data)) {
            $this->receiver_user_id = $data['receiver_user_id'];
        }
        $this->save();
        broadcast(new SurveyUpdated($this));
        return $this;
    }

    /**
     * Borra un conjunto de encuestas, 
     */
    static function deleteGroupByName(string $name): string
    {
        return DB::transaction(function () use ($name) {
            $ids = '';
            Survey::where('name', $name)->each(function ($survey) use (&$ids) {
                $ids .= "{$survey->id}, ";
                $survey->questions()->delete();
                $survey->delete();
            });
            return $ids;
        }, 3);
    }

    /**
     * busca la encuesta y compara el campo con los datos enviados, para verificar si es correcto
     */
    public static function answeredSurveyModel(array $data, int $user_id, string $title)
    {
        return DB::transaction(function () use ($data, $user_id, $title) {
            $survey = Survey::find($data['survey_id']);
            if ($survey->receiver_user_id != $user_id) {
                ErrorRequest::genericErrors(["La encuesta que tratas de responder no corresponde con el usuario logeado."], $title);
            }
            try {
                $iterator = 0;
                $survey->questions()->each(function ($question) use ($data, &$iterator) {
                    if ($question->is_boolean) {
                        if ($data['answer'][$iterator] == 1 || $data['answer'][$iterator] == 0) {
                            $question->answer_boolean = $data['answer'][$iterator];
                            $question->save();
                        } else {
                            throw new Exception("La pregunta {$question->name} espera un valor booleano (1|0).");
                        }
                    } else {
                        $question->answer_quantity = $data['answer'][$iterator];
                        $question->save();
                    }
                    $iterator++;
                });
            } catch (Exception $e) {
                ErrorRequest::genericErrors(["Ocurrio un error al almacenar las respuestas: '{$e->getMessage()}', (verifica que enviaste todas las respuestas y del tipo correcto)"], $title);
            }
            return $survey->fresh();
        }, 3);
    }

    /**
     * Verrifica si la encuesta tiene todos las preguntas contestadas.
     */
    function isAnswered(): bool
    {
        //el each no nos permite salir de la funcion con el "return false", solo rompe la funcion callback
        foreach ($this->questions as $question) {
            if (!$question->isAnswered()) {
                return false;
            }
        }
        return true;
    }

    /**
     * The users that belong to the Survey
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function receiver_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id', 'id',);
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
