<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\AnsweredSurveyRequest;
use App\Models\SurveyAnswer;

class ApiSurveyAnswerController extends Controller
{

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AnsweredSurveyRequest $request)
    {
        $title = 'Stores survey anwers v23.10.15';
        $data = SurveyAnswer::storeModel($request->validated(), $request->user()->id, $title);
        return HandleResponse::storeJson($title, $data);
    }
}
