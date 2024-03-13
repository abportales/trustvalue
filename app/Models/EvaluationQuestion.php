<?php

namespace App\Models;

use App\Events\EvaluationUpdated;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationQuestion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'evaluation_id',
        'question',
        'answer_a',
        'answer_b',
        'answer_c',
        'answer_d',
        'correct_answer',
        'comment'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $with = ['evaluation_answers'];

    /**
     * emitimos la notificiacion cuando cree o actualice
     */

    function emitEvaluationUpdated(): void
    {
        $evaluation = $this->evaluation;
        $this->evaluation->users()->each(function ($user) use ($evaluation) {
            broadcast(new EvaluationUpdated($evaluation, $user->id));
        });
    }

    /**
     * ATTRIBUTES
     */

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

    /**
     * Get all of the evaluation_answers for the EvaluationQuestion
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function evaluation_answers(): HasMany
    {
        return $this->hasMany(EvaluationAnswer::class);
    }
}
