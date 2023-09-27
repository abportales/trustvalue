<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\AnnouncementRequest;
use App\Http\Requests\AnnouncementUpdateRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;

class ApiAnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Announcement::indexModel($request->user());
        return HandleResponse::indexJson('Gets all announcements v23.9.5', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AnnouncementRequest $request)
    {
        $data = Announcement::storeModel($request->validated());
        return HandleResponse::storeJson('Stores a new announcement v23.9.5', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function show(Announcement $announcement)
    {
        return HandleResponse::showJson('Shows a specific announcement v23.9.5', $announcement);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function update(AnnouncementUpdateRequest $request, Announcement $announcement)
    {
        $msg = [];
        $data = $announcement->updateModel($request->validated(), $msg);
        return HandleResponse::updateJsonWithMsgs('Updates an existing announcement v23.9.5', $data, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function destroy(Announcement $announcement)
    {
        $msg = [];
        $announcement->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes a specific announcement v23.9.5', $announcement->id, $msg);
    }
}
