<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EvidenceRequest;
use App\Http\Requests\EvidenceUpdateRequest;
use App\Models\Evidence;

class ApiEvidenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(EvidenceRequest $request)
    {
        $title = empty($request->validated()) ? 'Gets all evidences v23.10.15' : 'Gets all evidences with filters v23.10.15';
        $data = Evidence::indexModel($request->validated());
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EvidenceRequest $request)
    {
        $title = 'Stores a new evidence v24.02.01';
        $data = Evidence::storeModel($request->validated(), $request->user()->id, $title);
        return HandleResponse::storeJson($title, $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Evidence  $evidence
     * @return \Illuminate\Http\Response
     */
    public function show(Evidence $evidence)
    {
        return HandleResponse::showJson('Shows a specific evidence v23.9.4', $evidence);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Evidence  $evidence
     * @return \Illuminate\Http\Response
     */
    public function update(EvidenceUpdateRequest $request, Evidence $evidence)
    {
        $msg = [];
        $data = $evidence->updateModel($request->validated(), $msg);
        return HandleResponse::updateJsonWithMsgs('Updates an existing evidence v23.9.4', $data, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Evidence  $evidence
     * @return \Illuminate\Http\Response
     */
    public function destroy(Evidence $evidence)
    {
        $msg = [];
        $evidence->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes a specific evidence and its files v23.9.4', $evidence->id, $msg);
    }
}
