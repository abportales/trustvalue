<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\File;
use App\Custom\Queries;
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
     * consulta con filtros
     */
    static function indexModel(array $data, bool $raw)
    {
        $paginate = $data['paginate'] ?? 50;
        $user = request()->user();
        if ($user->isAdmin) {
            if (!empty($data)) {
                $query = (new LaboralAbsence)->newQuery();
                if (array_key_exists('brand_id', $data)) {
                    $ids = self::getLaboralAbsencesIdsRelatedWithThisBrand($data['brand_id']);
                    $query->whereIn('id', $ids);
                }
                if (array_key_exists('user_id', $data)) {
                    $query->where('user_id', $data['user_id']);
                }
                Queries::betweenDates($query, $data, 'created_at');
                if ($raw) {
                    return $query->get();
                }
                return $query->paginate($paginate);
            } else {
                if ($raw) {
                    return LaboralAbsence::all();
                }
                return LaboralAbsence::paginate($paginate);
            }
        } else {
            return $user->laboral_absences()->paginate();
        }
    }

    /**
     * Crea una falta dependiendo de la razón
     */
    static function storeModel(array $data, User $user, string $title)
    {
        //evitamos que envíen mas de una falta "repetida" al día
        self::avoidRepeatedAbsence($data['reason'], $user->id, $title);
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
                $remaining_days = $user->getRemainingDaysForVacations(0);
                $asked_days = LawHoliday::calculatedDiffInDaysBetween($laboral_absence->start_vacation_date, $laboral_absence->end_vacation_date);
                if ($remaining_days <= 0 || $asked_days > $remaining_days) { //esta pidiendo mas de los que le quedan
                    ErrorRequest::genericErrors(["Estas solicitando {$asked_days} días y solo tienes {$remaining_days} días disponibles."], $title);
                }
                //se autorizan los días y los guarda
                break;
        }
        $laboral_absence->save();
        return $laboral_absence;
    }

    /**
     * Actualizamos una falta, a excepción de la razón
     */
    function updateModel(array $data, string $title, &$msg)
    {
        $this->rest_date = today();
        switch ($this->reason) {
                //case self::REASONS[0]: //descanso, no hay nada nuevo q agregar
            case self::REASONS[1]: //incapacidad
                if (array_key_exists('description', $data)) {
                    $this->description = $data['description'];
                }
                if (array_key_exists('evidence', $data)) {
                    $this->evidence = File::replace_file($data['evidence'], '', "employee_{$this->user->id}" . '_evidence', self::PATH, $this->evidence, $msg);
                }
                break;
            case self::REASONS[2]: //vacaciones
                if (array_key_exists('start_vacation_date', $data)) {
                    $this->start_vacation_date = $data['start_vacation_date'];
                }
                if (array_key_exists('end_vacation_date', $data)) {
                    $this->end_vacation_date = $data['end_vacation_date'];
                }
                $remaining_days = $this->user->getRemainingDaysForVacations($this->id);
                $asked_days = LawHoliday::calculatedDiffInDaysBetween($this->start_vacation_date, $this->end_vacation_date);
                if ($remaining_days == 0 || $asked_days > $remaining_days) { //esta pidiendo mas de los que le quedan
                    ErrorRequest::genericErrors(["Estas solicitando {$asked_days} días y solo tienes {$remaining_days} días disponibles."], $title);
                }
                //se autorizan los días y los guarda
                break;
        }
        $this->save();
        return $this;
    }

    /**
     * Elimina la evidencia y los archivos relacionados.
     */
    function deleteModel(array &$msg): void
    {
        $msg[] = File::deleteFile($this->evidence);
        $msg = array_filter($msg);
        $this->delete();
    }

    /**
     * validamos que la falta que esta enviando no se repita varias veces al día.
     */
    static function avoidRepeatedAbsence(string $reason, int $user_id, string $title)
    {
        $today = today()->toDateString('Y-m-d');
        $exists = LaboralAbsence::where([
            ['user_id', $user_id],
            ['reason', $reason],
            ['rest_date', $today]
        ])->first();
        if (isset($exists)) {
            ErrorRequest::genericErrors(["Ya has enviado una falta de tipo: {$reason} el día de hoy"], $title);
        }
    }

    /**
     * se hacen 3 consultas basadas en los 3 tipos de usuarios que existen, se unifican y se mandan los ids de estos
     * para despues ser filtrados.
     */
    static function getLaboralAbsencesIdsRelatedWithThisBrand(int $id): array
    {
        $laboral_absences_ids_trought_user_id = collect();
        $laboral_absences_ids_trought_user_id->add(
            LaboralAbsence::join('users', 'laboral_absences.user_id', '=', 'users.id')
                ->join('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id')
                ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
                ->join('brands', 'brands.id', '=', 'regions.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_absences.id')
        );

        $laboral_absences_ids_trought_user_id->add(
            LaboralAbsence::join('users', 'laboral_absences.user_id', '=', 'users.id')
                ->join('regions', 'regions.id', '=', 'users.region_id')
                ->join('brands', 'brands.id', '=', 'regions.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_absences.id')
        );

        $laboral_absences_ids_trought_user_id->add(
            LaboralAbsence::join('users', 'laboral_absences.user_id', '=', 'users.id')
                ->join('brands', 'brands.id', '=', 'users.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_absences.id')
        );
        return $laboral_absences_ids_trought_user_id->collapse()->toArray();
    }

    /**
     * RELATIONSHIPS
     */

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
