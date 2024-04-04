<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserUpdatedRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ApiUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(UserRequest $request)
    {
        $data = User::indexModel($request->validated());
        return HandleResponse::indexJson('Get all users v23.10.10', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        $response = User::store($request->validated());
        return HandleResponse::storeJson('Stores a new user v23.11.02', $response);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return HandleResponse::showJson('Shows a specific user v23.9.1', $user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdatedRequest $request, User $user)
    {
        $msg = [];
        $dataLog = json_encode($request->validated());
        env('APP_ENV') == 'local' ? logger("Entering to controller with data: $dataLog") : '';
        $user->updateModel($request->validated(), $msg);
        return HandleResponse::updateJsonWithMsgs('Updates an existing user v24.04.02', $user, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $msg = [];
        $user->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes a specific user v23.9.1', $user->id, $msg);
    }
}
