<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\LaboralAttendanceRequest;
use App\Models\LaboralAttendance;
use Illuminate\Http\JsonResponse;

class ApiQueryAttendanceController extends Controller
{
    /**
     * Esta consulta unira todos los motivos que podria tener un empleado en un reporte
     * asistencia | descanso | incapacidad | vacaciones
     * 
     * en futuras entregas se anexaran los index de las nuevas tablas, por el momento solo existe laboral_attendance
     */
    function EmployeesDailyReason(LaboralAttendanceRequest $request): JsonResponse
    {
        $data = $request->validated();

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

        return HandleResponse::indexJson('Query employees daily reason v23.9.7', $query->paginate(50));
    }
}
