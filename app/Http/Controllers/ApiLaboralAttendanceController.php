<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\LaboralAttendanceRequest;
use App\Models\LaboralAttendance;

class ApiLaboralAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(LaboralAttendanceRequest $request)
    {
        $title = empty($request->validated()) ? 'Gets all laboral attendances v23.9.2' : 'Gets all laboral attendances with filters v23.9.2';
        $data = LaboralAttendance::indexWithFilters($request->validated(), $title);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LaboralAttendanceRequest $request)
    {
        $title = 'Stores a new laboral attendance v23.9.6';
        $data = LaboralAttendance::storeModel($request, $request->validated(), $title);
        return HandleResponse::storeJson($title, $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LaboralAttendance  $laboralAttendance
     * @return \Illuminate\Http\Response
     */
    public function show(LaboralAttendance $laboralAttendance)
    {
        return HandleResponse::showJson('Shows a specific laboral attendances v23.9.2', $laboralAttendance);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LaboralAttendance  $laboralAttendance
     * @return \Illuminate\Http\Response
     */
    public function update(LaboralAttendanceRequest $request, LaboralAttendance $laboralAttendance)
    {
        $title = 'Updates field end_work_day for the current user logged  v23.9.7';
        $data = $laboralAttendance->updateModel($request, $request->validated(), $title);
        return HandleResponse::updateJson($title, $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LaboralAttendance  $laboralAttendance
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaboralAttendance $laboralAttendance)
    {
        $laboralAttendance->delete();
        return HandleResponse::deleteJson('Deletes a specific laboral attendances v23.9.2', $laboralAttendance->id);
    }
}
