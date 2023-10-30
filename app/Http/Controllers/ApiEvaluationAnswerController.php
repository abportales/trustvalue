<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\EvaluationAnswerRequest;
use App\Models\EvaluationAnswer;

class ApiEvaluationAnswerController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EvaluationAnswerRequest $request)
    {
        $title = 'Stores the answers to the evaluation v23.10.15';
        $evaluation_answer = EvaluationAnswer::storeModel($request->validated(), $request->user()->id, $title);
        return HandleResponse::storeJson($title, $evaluation_answer);
    }
}
