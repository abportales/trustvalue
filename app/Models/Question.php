<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'answer_boolean',
        'answer_quantity',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
        'answer_boolean',
        'answer_quantity',
    ];

    protected $casts = [
        'is_boolean' => 'boolean',
        'answer_boolean' => 'boolean'
    ];

    protected $appends = ['answer'];

    // protected $with = ['survey']; algo falla, pero no muestra ningun error, posiblemente sea el appends, se hizo de forma manual desde el index

    /**
     * Actualiza todas las preguntas que coincidan con el mismo nombre
     */
    public function updateGroupByName(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $data_updated = [];
            Question::where('name', $this->name)->each(function ($question) use (&$data_updated, $data) {
                $question->update($data);
                $data_updated[] = $question;
            });
            return $data_updated;
        }, 3);
    }

    /**
     * Verifica si la pregunta ya ha sido respondida o no
     */
    function isAnswered(): bool
    {
        return (is_null($this->answer_boolean) && is_null($this->answer_quantity)) ? false : true;
    }

    /**
     * Atributos
     */
    protected function answer(): Attribute
    {
        return new Attribute(
            get: fn () => ($this->is_boolean) ? $this->answer_boolean : $this->answer_quantity
        );
    }

    /**
     * Get the survey that owns the Question
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
