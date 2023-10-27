<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EvaluationQuestionRequest;
use App\Models\EvaluationQuestion;

class ApiEvaluationQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return HandleResponse::indexJson('Gets all evaluation questions v23.10.13', EvaluationQuestion::paginate(50));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EvaluationQuestionRequest $request)
    {
        $evaluationQuestion = EvaluationQuestion::create($request->validated());
        $evaluationQuestion->emitEvaluationUpdated();
        $evaluationQuestion->unsetRelations();
        return HandleResponse::storeJson('Stores a new question in its evalution v23.10.14', $evaluationQuestion);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EvaluationQuestion  $evaluationQuestion
     * @return \Illuminate\Http\Response
     */
    public function show(EvaluationQuestion $evaluationQuestion)
    {
        return HandleResponse::showJson('Shows a specific evaluation question v23.10.13', $evaluationQuestion);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EvaluationQuestion  $evaluationQuestion
     * @return \Illuminate\Http\Response
     */
    public function update(EvaluationQuestionRequest $request, EvaluationQuestion $evaluationQuestion)
    {
        $evaluationQuestion->update($request->validated());
        $evaluationQuestion->fresh();
        $evaluationQuestion->emitEvaluationUpdated();
        $evaluationQuestion->unsetRelations();
        return HandleResponse::updateJson('Updates an existing question v23.10.14', $evaluationQuestion);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EvaluationQuestion  $evaluationQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(EvaluationQuestion $evaluationQuestion)
    {
        $evaluationQuestion->delete();
        $evaluationQuestion->evaluation_answers()->delete();
        return HandleResponse::deleteJson('Deletes a specific evaluation question and its answers v23.10.14', $evaluationQuestion->id);
    }
}
