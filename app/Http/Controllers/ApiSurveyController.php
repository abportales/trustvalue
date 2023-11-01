<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\SurveyRequest;
use App\Models\Survey;

class ApiSurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(SurveyRequest $request)
    {
        $data = Survey::indexModel($request->validated(), $request->user());
        return HandleResponse::indexJson('Get all surveys v23.10.16', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SurveyRequest $request)
    {
        $data = Survey::storeModel($request->validated());
        return HandleResponse::storeJson('Stores a group of surveys with its questions v23.10.15', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Survey  $survey
     * @return \Illuminate\Http\Response
     */
    public function show(Survey $survey)
    {
        return HandleResponse::showJson('Shows a specific survey from specific user v23.10.11', $survey);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Survey  $survey
     * @return \Illuminate\Http\Response
     */
    public function update(SurveyRequest $request, Survey $survey)
    {
        $data = $survey->updateModel($request->validated());
        return HandleResponse::updateJson('Updates a specific survey v23.10.15', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Survey  $survey
     * @return \Illuminate\Http\Response
     */
    public function destroy(Survey $survey)
    {
        $survey->deleteModel();
        return HandleResponse::deleteJson('Deletes a specific survey with its questions and answers v23.10.15', $survey->id);
    }
}
