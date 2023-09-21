<?php

namespace App\Models;

use App\Custom\Geolocation;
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

    /**
     * Si se especifica el usuario, solo regresa las asistencias del mismo
     */
    static function byUser(array $data)
    {
        if (array_key_exists('user_id', $data)) {
            $user = User::find($data['user_id']);
            return $user->laboral_attendances()->paginate(50);
        } else {
            return LaboralAttendance::paginate(50);
        }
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
     * enviamos los datos para insertarlos directo y la petición para obtener los datos del usuario logeado
     */
    function updateModel(Request $request, array $data, string $title): LaboralAttendance
    {
        //si falla esta validacion aborta con un json
        Geolocation::assertItIsInTheZone($request->user()->branch_office, $data['latitude'], $data['longitude'], $title);
        $this->end_work_day = now();
        $this->save();
        return $this;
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
