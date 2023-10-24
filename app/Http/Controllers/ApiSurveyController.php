<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\AnsweredSurveyRequest;
use App\Http\Requests\SurveyRequest;
use App\Models\Survey;
use Illuminate\Http\Request;

class ApiSurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Survey::indexModel($request->user());
        return HandleResponse::indexJson('Get all surveys v23.10.12', $data);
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
        return HandleResponse::storeJson('Stores a group of surveys with its questions v23.10.11', $data);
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
        return HandleResponse::updateJson('Updates a specific survey v23.10.11', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Survey  $survey
     * @return \Illuminate\Http\Response
     */
    public function destroy(Survey $survey)
    {
        $survey->questions()->delete();
        $survey->delete();
        return HandleResponse::deleteJson('Deletes a specific survey v23.10.11', $survey->id);
    }

    /**
     * Remove the group of resources from storage.
     *
     * @param  \App\Models\Survey  $survey
     * @return \Illuminate\Http\Response
     */
    public function destroyByName(Survey $survey)
    {
        $ids = Survey::deleteGroupByName($survey->name);
        return HandleResponse::deleteJson('Deletes a group of surveys v23.10.11', substr($ids, 0, -2));
    }

    public function answeredSurvey(AnsweredSurveyRequest $request)
    {
        $title = 'Stores answered survey v23.10.12';
        $data = Survey::answeredSurveyModel($request->validated(), $request->user()->id, $title);
        return HandleResponse::storeJson($title, $data);
    }
}
