<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;

class ApiBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(BrandRequest $request)
    {
        $title = Empty($request->validated()) ? 'Gets all brands v23.9.3' : 'Gets all brands by company v23.9.3';
        $data = Brand::indexWithFilters($request->validated(), $title);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BrandRequest $request)
    {
        $brand = Brand::create($request->validated());
        return HandleResponse::storeJson('Stores new brand v23.9.1', $brand);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function show(Brand $brand)
    {
        return HandleResponse::showJson('Shows specific brand v23.9.1', $brand);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function update(BrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());
        $brand->unsetRelation('company');
        return HandleResponse::updateJson('Updates an existing brand v23.9.1', $brand);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return HandleResponse::deleteJson('Delete specific brand v23.9.1', $brand->id);
    }
}
