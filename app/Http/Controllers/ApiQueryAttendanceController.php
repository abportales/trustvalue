<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\LaboralAttendanceRequest;
use App\Models\LaboralAbsence;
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
        $unionQuery = collect();
        $unionQuery->add(LaboralAbsence::indexModel($data, true));
        $unionQuery->add(LaboralAttendance::indexWithFilters($data, true));
        return HandleResponse::indexJson('Query employees daily reason v23.11.01', $unionQuery->collapse()->paginate(50));
    }
}
