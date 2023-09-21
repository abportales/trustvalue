<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\RegionRequest;
use App\Models\Region;

class ApiRegionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(RegionRequest $request)
    {
        $title = Empty($request->validated()) ? 'Gets all regions v23.9.1' : 'Gets all regions by brand v23.9.1';
        $data = Region::byBrand($request->validated(), $title);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RegionRequest $request)
    {
        $region = Region::create($request->validated());
        return HandleResponse::storeJson('Stores a new region v23.9.1', $region);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Region  $region
     * @return \Illuminate\Http\Response
     */
    public function show(Region $region)
    {
        return HandleResponse::showJson('Shows a specific region v23.9.1', $region);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Region  $region
     * @return \Illuminate\Http\Response
     */
    public function update(RegionRequest $request, Region $region)
    {
        $region->update($request->validated());
        $region->unsetRelation('brand');
        return HandleResponse::updateJson('Updates an existing region v23.9.1', $region);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Region  $region
     * @return \Illuminate\Http\Response
     */
    public function destroy(Region $region)
    {
        $region->delete();
        return HandleResponse::deleteJson('Deletes a specific region v23.9.1', $region->id);
    }
}
