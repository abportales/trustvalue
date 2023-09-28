<?php

namespace App\Models;

use App\Custom\Geolocation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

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
    ];

    protected $casts = [
        'start_work_day' => 'datetime:Y-m-d H:i:s',
        'end_work_day' => 'datetime:Y-m-d H:i:s',
    ];

    protected $with = ['user'];

    protected $appends = ['reason'];

    /**
     * Consulta dependiendo de los filtros: marca, usuario, fechas inicio/fin
     */
    static function indexWithFilters(array $data)
    {
        $query = (new LaboralAttendance)->newQuery();
        if (array_key_exists('brand_id', $data)) {
            $query->join('users', 'users.id', '=', 'laboral_attendances.user_id')
                ->join('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id')
                ->join('regions', 'regions.id', '=', 'branch_offices.region_id')
                ->join('brands', 'brands.id', '=', 'regions.brand_id')
                ->where('brands.id', $data['brand_id']);
        }
        if (array_key_exists('user_id', $data)) {
            $query->where('user_id', $data['user_id']);
        }
        $query->betweenDates($data);
        return $query->paginate(50);
    }

    /**
     * enviamos los datos para insertarlos directo y la petición para obtener los datos del usuario logeado
     */
    static function storeModel(Request $request, array $data, string $title): LaboralAttendance
    {
        //si falla esta validacion aborta con un json
        Geolocation::assertItIsInTheZone($request->user()->branch_office, $data['latitude'], $data['longitude'], $title);
        $laboral_attendance = new LaboralAttendance($data);
        $laboral_attendance->user_id = $request->user()->id;
        $laboral_attendance->start_work_day = now();
        $laboral_attendance->save();
        return $laboral_attendance;
    }

    /**
     * enviamos la ubicación para validar y posteriormente guardar la hora de salida 
     * la petición para obtener los datos del usuario logeado
     */
    function updateModel(Request $request, array $data, string $title): LaboralAttendance
    {
        //si falla esta validación aborta con un json
        Geolocation::assertItIsInTheZone($request->user()->branch_office, $data['latitude'], $data['longitude'], $title);
        $this->end_work_day = now();
        $this->save();
        return $this;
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
}
