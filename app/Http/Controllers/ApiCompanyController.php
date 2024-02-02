<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;

class ApiCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return HandleResponse::indexJson('Get all companies v23.9.1', Company::paginate(50));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CompanyRequest $request)
    {
        $company = Company::storeModel($request->validated());
        return HandleResponse::storeJson('Stores new company v24.10.02', $company);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function show(Company $company)
    {
        return HandleResponse::showJson('Shows specific company v23.9.1', $company);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function update(CompanyUpdateRequest $request, Company $company)
    {
        $msg = [];
        $company->updateModel($request->validated(), $msg);
        return HandleResponse::updateJsonWithMsgs('Updates existing company v24.01.02', $company, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function destroy(Company $company)
    {
        $msg = [];
        $company->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes specific company v23.9.1', $company->id, $msg);
    }
}
