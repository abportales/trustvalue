<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\BranchOfficeRequest;
use App\Models\BranchOffice;

class ApiBranchOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(BranchOfficeRequest $request)
    {
        $title = empty($request->validated()) ? 'Gets all branch offices v23.9.1' : 'Gets all branch offices by region v23.9.1';
        $data = BranchOffice::byRegion($request->validated(), $title);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BranchOfficeRequest $request)
    {
        $branch_office = BranchOffice::create($request->validated());
        return HandleResponse::storeJson('Store new branch offices v23.9.1', $branch_office);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BranchOffice  $branchOffice
     * @return \Illuminate\Http\Response
     */
    public function show(BranchOffice $branchOffice)
    {
        return HandleResponse::showJson('Show specific branch offices v23.9.1', $branchOffice);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BranchOffice  $branchOffice
     * @return \Illuminate\Http\Response
     */
    public function update(BranchOfficeRequest $request, BranchOffice $branchOffice)
    {
        $branchOffice->update($request->validated());
        $branchOffice->unsetRelation('region');
        return HandleResponse::updateJson('Show specific branch offices v23.9.1', $branchOffice);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BranchOffice  $branchOffice
     * @return \Illuminate\Http\Response
     */
    public function destroy(BranchOffice $branchOffice)
    {
        $branchOffice->delete();
        return HandleResponse::deleteJson('Show specific branch offices v23.9.1', $branchOffice->id);
    }
}
