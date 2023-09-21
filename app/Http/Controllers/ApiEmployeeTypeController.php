<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EmployeeTypeRequest;
use App\Models\EmployeeType;

class ApiEmployeeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return HandleResponse::indexJson('Gets all employee types v23.9.1', EmployeeType::paginate(50));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeTypeRequest $request)
    {
        $employee_type = EmployeeType::create($request->validated());
        return HandleResponse::storeJson('Stores a new employee type v23.9.1', $employee_type);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeType  $employeeType
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeType $employeeType)
    {
        return HandleResponse::showJson('Shows a specific employee type v23.9.1', $employeeType);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmployeeType  $employeeType
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeTypeRequest $request, EmployeeType $employeeType)
    {
        $employeeType->update($request->validated());
        return HandleResponse::updateJson('Updates an existing employee type v23.9.1', $employeeType);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeType  $employeeType
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeType $employeeType)
    {
        $employeeType->delete();
        return HandleResponse::deleteJson('Deletes a specific employee type', $employeeType->id);
    }
}
