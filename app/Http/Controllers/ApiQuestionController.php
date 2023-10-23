<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;

class ApiQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return HandleResponse::indexJson('Gets all questions v23.10.11', Question::with('survey')->paginate(50));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(QuestionRequest $request)
    {
        $data = Question::create($request->validated());
        return HandleResponse::storeJson('Stores a new question v23.10.11', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function show(Question $question)
    {
        $question = Question::where('id', $question->id)->with('survey')->first();
        return HandleResponse::showJson('Shows a specific question v23.10.11', $question);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function update(QuestionRequest $request, Question $question)
    {
        $question->update($request->validated());
        return HandleResponse::updateJson('Updates an existing question v23.10.11', $question->fresh());
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function destroy(Question $question)
    {
        $question->delete();
        return HandleResponse::deleteJson('Deletes a specific question v23.10.11', $question->id);
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function updateByName(QuestionRequest $request, Question $question)
    {
        $data = $question->updateGroupByName($request->except('survey'));
        return HandleResponse::updateJson('Updates an existing question v23.10.11', $data);
    }
}
