<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\Geolocation;
use App\Custom\Time;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaboralAttendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $guarded = [
        'user_id',
        'start_work_day',
        'end_work_day',
        'branch_office_id',
        'sold_pieces'
    ];

    protected $casts = [
        'start_work_day' => 'datetime:Y-m-d H:i:s',
        'end_work_day' => 'datetime:Y-m-d H:i:s',
    ];

    protected $with = ['user', 'branch_office'];

    protected $appends = ['reason'];

    /**
     * Consulta dependiendo de los filtros: marca, usuario, fechas inicio/fin
     */
    static function indexWithFilters(array $data, bool $raw)
    {
        $query = (new LaboralAttendance)->newQuery();
        if (array_key_exists('brand_id', $data)) {
            $ids = self::getLaboralAttendancesIdsRelatedWithThisBrand($data['brand_id']);
            $query->whereIn('id', $ids);
        }
        if (array_key_exists('user_id', $data)) {
            $query->where('user_id', $data['user_id']);
        }
        $query->betweenDates($data);
        if ($raw) {
            return $query->get();
        }
        return $query->paginate(50);
    }

    /**
     * enviamos los datos para insertarlos directo y la petición para obtener los datos del usuario logeado
     * v23.9.8 ahora tenemos que validar si el empleado puede registrar varias asistencias al dia, basados en su campo
     * 'limited_attendance' si lo tiene permitido, debemos de consultar la region/marca a la que pertenece, recuperar 
     * la ubicación de cada sucursal y verificar si esta en una válida y registrarlo como asistencia.
     */
    static function storeModel(Request $request, array $data, string $title): LaboralAttendance
    {
        return DB::transaction(function () use ($request, $data, $title) {
            $laboral_attendance = new LaboralAttendance($data);
            $user = $request->user();
            $start_work_day = Time::getTime(data_get($data, 'start_work_day'));
            /**
             * se elimino ya que no permitía reportar asistencia al dia siguiente porque habia dejado una o varias sesiones abiertas
             * esto era un requisito del cliente, pero en futuras entregas solicito quitarlo
             * esto a su vez, anula una de las pruebas automatizadas (store_error_duplicate_attendance_employee)
             */
            // self::uniqueAttendance($user->id, $start_work_day);
            if ($user->limited_attendance) { //empleado que solo puede registrar una asistencia al día.
                //si falla esta validacion aborta con un json
                Geolocation::confirmingEmployeeIsInBranchOffice($user->branch_office, $data['latitude'], $data['longitude'], $title);
                $laboral_attendance->branch_office_id = $user->branch_office->id;
            } else {
                //validamos de donde sacaremos la lista de sucursales, de la region o de la marca.
                if (isset($user->brand_id)) {
                    //obtenemos las sucursales válidas donde puede registrar una asistencia, del conjunto de regiones asignadas a esa marca.
                    $branch_offices = $user->brand->getAllMyBranchOffices();
                } else {
                    //obtenemos las sucursales válidas donde puede registrar una asistencia, por su región asignada.
                    $branch_offices = $user->region->branch_offices()->select('id', 'latitude', 'longitude')->get()->toArray();
                }
                //basado en las sucursales, valida una ubicacion válida entre ellas y retorna el id de esa sucursal para guardarlo.
                $laboral_attendance->branch_office_id = Geolocation::confirmingEmployeeIsInRegion($branch_offices, $data['latitude'], $data['longitude'], $title);
            }
            $laboral_attendance->user_id = $user->id;
            $laboral_attendance->start_work_day = $start_work_day;
            $laboral_attendance->save();
            return $laboral_attendance;
        }, 3);
    }

    /**
     * Enviamos la ubicación para validar el punto donde dio de alta de asistencia y debe estar al menos a 50mts
     */
    function updateModel(array $data, string $title): LaboralAttendance
    {
        //si falla esta validación aborta con un json
        Geolocation::confirmingEmployeeIsInBranchOffice($this->branch_office, $data['latitude'], $data['longitude'], $title);
        $this->end_work_day = Time::getTime(data_get($data, 'end_work_day'));
        $this->sold_pieces = data_get($data, 'sold_pieces');
        $this->save();
        return $this;
    }

    /**
     * se hacen 3 consultas basadas en los 3 tipos de usuarios que existen, se unifican y se mandan los ids de estos
     * para despues ser filtrados.
     */
    static function getLaboralAttendancesIdsRelatedWithThisBrand(int $id): array
    {
        $laboral_attendances_ids_trought_user_id = collect();
        $laboral_attendances_ids_trought_user_id->add(
            LaboralAttendance::join('users', 'laboral_attendances.user_id', '=', 'users.id')
                ->join('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id')
                ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
                ->join('brands', 'brands.id', '=', 'regions.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_attendances.id')
        );

        $laboral_attendances_ids_trought_user_id->add(
            LaboralAttendance::join('users', 'laboral_attendances.user_id', '=', 'users.id')
                ->join('regions', 'regions.id', '=', 'users.region_id')
                ->join('brands', 'brands.id', '=', 'regions.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_attendances.id')
        );

        $laboral_attendances_ids_trought_user_id->add(
            LaboralAttendance::join('users', 'laboral_attendances.user_id', '=', 'users.id')
                ->join('brands', 'brands.id', '=', 'users.brand_id')
                ->where('brands.id', $id)
                ->pluck('laboral_attendances.id')
        );
        return $laboral_attendances_ids_trought_user_id->collapse()->toArray();
    }

    /**
     * verificamos que no quiera hacer otro inicio de sesión sin haber cerrado el actual.
     */
    private static function uniqueAttendance(int $id, $start_work_day): void
    {
        $getCurrentDate = $start_work_day->format('Y-m-d');
        $attendances = LaboralAttendance::where('user_id', $id)
            ->whereNull('end_work_day')
            ->whereDate('start_work_day', $getCurrentDate)
            ->get();
        if (count($attendances) > 0) {
            ErrorRequest::genericErrors(['Ya tienes una sesión activa.'], 'laboral_attendances.store');
        }
    }

    /************************************************************** Atributos */
    /**
     * nos agrega un campo extra a las consultas, solo como motivo y al unir con otras tablas podamos apreciar y filtrar
     */
    protected function reason(): Attribute
    {
        return new Attribute(
            get: fn () => 'Asistencia',
        );
    }
    /************************************************************** Local Scopes */
    /**
     * illuminate\database\eloquent\builder
     */
    function scopeBetweenDates(Builder $query, array $data)
    {
        $start_date_zero = null;
        $end_date_overloaded = null;
        if (array_key_exists('start_date', $data)) {
            //asignamos la primer hora posible del día [00:00:00]
            $start_date_zero = Carbon::createFromFormat('Y-m-d', $data['start_date'])->setTimeFromTimeString('00:00:00');
        }
        if (array_key_exists('end_date', $data)) {
            //asignamos la ultima hora posible del dia [23:59:59]
            $end_date_overloaded = Carbon::createFromFormat('Y-m-d', $data['end_date'])->setTimeFromTimeString('23:59:59');
        }
        if (isset($start_date_zero) && isset($end_date_overloaded)) {
            $query->whereBetween('start_work_day', [$start_date_zero, $end_date_overloaded]);
        } else if (isset($start_date_zero)) {
            $query->where('start_work_day', '>=', $start_date_zero);
        } else if (isset($end_date_overloaded)) {
            $query->where('start_work_day', '<=', $end_date_overloaded);
        }
    }

    /**
     * Get the user that owns the LaboralAttendance
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the branch_office that owns the LaboralAttendance
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch_office(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class);
    }
}
