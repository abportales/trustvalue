<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\LaboralAbsenceRequest;
use App\Http\Requests\LaboralAbsenceUpdatedRequest;
use App\Models\LaboralAbsence;

class ApiLaboralAbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(LaboralAbsenceRequest $request)
    {
        $title = empty($request->validated()) ? 'Get all laboral absences v23.11.01' : 'Get all laboral absences with filters v23.11.01';
        $data = LaboralAbsence::indexModel($request->validated(), false);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LaboralAbsenceRequest $request)
    {
        $title = 'Stores a new laboral absence v23.11.01';
        $data = LaboralAbsence::storeModel($request->validated(), $request->user(), $title);
        return HandleResponse::storeJson($title, $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LaboralAbsence  $laboralAbsence
     * @return \Illuminate\Http\Response
     */
    public function show(LaboralAbsence $laboralAbsence)
    {
        return HandleResponse::showJson('Shows a specific laboral absence v23.11.01', $laboralAbsence);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LaboralAbsence  $laboralAbsence
     * @return \Illuminate\Http\Response
     */
    public function update(LaboralAbsenceUpdatedRequest $request, LaboralAbsence $laboralAbsence)
    {
        $title = 'Updates an existing laboral absence v23.11.01';
        $msg = [];
        $data = $laboralAbsence->updateModel($request->validated(), $title, $msg);
        return HandleResponse::updateJsonWithMsgs($title, $data, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LaboralAbsence  $laboralAbsence
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaboralAbsence $laboralAbsence)
    {
        $msg = [];
        $laboralAbsence->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes a specific laboral absence v23.11.01', $laboralAbsence->id, $msg);
    }
}
