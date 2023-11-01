<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\LaboralAbsenceRequest;
use App\Models\LaboralAbsence;
use Illuminate\Http\Request;

class ApiLaboralAbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(LaboralAbsenceRequest $request)
    {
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
    public function update(Request $request, LaboralAbsence $laboralAbsence)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LaboralAbsence  $laboralAbsence
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaboralAbsence $laboralAbsence)
    {
        //
    }
}
