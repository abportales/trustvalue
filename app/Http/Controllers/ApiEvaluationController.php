<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EvaluationRequest;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class ApiEvaluationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Evaluation::indexModel($request->user());
        return HandleResponse::indexJson('Get all evaluations v23.10.13', $data);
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
        return HandleResponse::storeJson('Stores a group of empty evaluations v23.10.13', $data);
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
        $data = $evaluation->updateModel($request->validated());
        return HandleResponse::storeJson('Updates an existing evaluation v23.10.13', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Evaluation  $evaluation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->evaluation_questions()->delete();
        $evaluation->delete();
        return HandleResponse::deleteJson('Deletes a specific evaluation with its questions v23.10.13', $evaluation->id);
    }
}
