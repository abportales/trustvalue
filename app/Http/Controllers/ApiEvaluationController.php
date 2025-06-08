<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EvaluationRequest;
use App\Models\Evaluation;

class ApiEvaluationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(EvaluationRequest $request)
    {
        $title = empty($request->validated()) ? 'Get all evaluations v23.10.17' : 'Get all evaluations by filters v23.10.16';
        /** @var \Illuminate\Http\Request $request */
        $data = Evaluation::indexModel($request->validated(), $request->user());
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EvaluationRequest $request)
    {
        $data = Evaluation::storeModel($request->validated());
        return HandleResponse::storeJson('Stores a group of empty evaluations v25.05.01', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Evaluation  $evaluation
     * @return \Illuminate\Http\Response
     */
    public function show(Evaluation $evaluation)
    {
        return HandleResponse::showJson('Shows a specific evaluation v23.10.13', $evaluation);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Evaluation  $evaluation
     * @return \Illuminate\Http\Response
     */
    public function update(EvaluationRequest $request, Evaluation $evaluation)
    {
        $evaluation->update($request->validated());
        return HandleResponse::updateJson('Updates an existing evaluation v23.10.14', $evaluation);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Evaluation  $evaluation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->deleteModel();
        return HandleResponse::deleteJson('Deletes a specific evaluation with its questions v25.05.01', $evaluation->id);
    }
}
