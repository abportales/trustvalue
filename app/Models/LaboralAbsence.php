<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboralAbsence extends Model
{
    use HasFactory, SoftDeletes;

    public const REASONS = ['descanso', 'incapacidad', 'vacaciones'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'rest_date' => 'datetime:Y-m-d',
        'start_vacation_date' => 'datetime:Y-m-d',
        'end_vacation_date' => 'datetime:Y-m-d',
    ];

    protected $fillable = ['reason'];

    protected $with = ['user'];

    protected const PATH = 'laboral_absences';

    /**
     * Crea una falta dependiendo de la razón
     */
    static function storeModel(array $data, User $user, string $title)
    {
        $laboral_absence = new LaboralAbsence($data);
        $laboral_absence->rest_date = today();
        $laboral_absence->user_id = $user->id;
        switch ($data['reason']) {
                //case self::REASONS[0]: //descanso, no hay nada nuevo q agregar
            case self::REASONS[1]: //incapacidad
                $laboral_absence->description = $data['description'];
                if (array_key_exists('evidence', $data)) {
                    $laboral_absence->evidence = File::createFile($data['evidence'], '', "employee_$user->id" . '_evidence', self::PATH);
                }
                break;
            case self::REASONS[2]: //vacaciones
                $laboral_absence->start_vacation_date = $data['start_vacation_date'];
                $laboral_absence->end_vacation_date = $data['end_vacation_date'];
                $remaining_days = $user->getRemainingDaysForVacations();
                $asked_days = $laboral_absence->end_vacation_date->diffInDays($laboral_absence->start_vacation_date);
                // dd($remaining_days, $asked_days); 
                if ($remaining_days == 0 || $asked_days > $remaining_days) { //esta pidiendo mas de los que le quedan
                    ErrorRequest::genericErrors(["Estas solicitando mas días de los que te quedan disponibles, tienes {$remaining_days} días disponibles."], $title);
                }
                //se autorizan los días y los guarda
                break;
        }
        $laboral_absence->save();
        return $laboral_absence;
    }

    /**
     * Get the user that owns the LaboralAbsence
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
