<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\SimulatorRequest;
use App\Models\Simulator;
use Illuminate\Http\Request;

class ApiSimulatorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Simulator::indexModel($request->user());
        return HandleResponse::indexJson('Gets all simulators v23.11.02', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SimulatorRequest $request)
    {
        $simulator = Simulator::storeModel(collect($request->validated()));
        return HandleResponse::storeJson('Stores a new simulator v23.11.02', $simulator);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Simulator  $simulator
     * @return \Illuminate\Http\Response
     */
    public function show(Simulator $simulator)
    {
        return HandleResponse::showJson('Shows a specific simulator v23.11.02', $simulator);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Simulator  $simulator
     * @return \Illuminate\Http\Response
     */
    public function update(SimulatorRequest $request, Simulator $simulator)
    {
        $simulator->updateModel(collect($request->validated()));
        return HandleResponse::updateJson('Updates an existing simulator v23.11.02', $simulator);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Simulator  $simulator
     * @return \Illuminate\Http\Response
     */
    public function destroy(Simulator $simulator)
    {
        $simulator->products()->detach();
        $simulator->delete();
        return HandleResponse::deleteJson('Deletes a specific simulator', $simulator->id);
    }
}
