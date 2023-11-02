<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Models\LawHoliday;
use Illuminate\Http\Request;

class ApiLawHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return HandleResponse::indexJson('Gets all law holidays v23.11.01', LawHoliday::paginate(50));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LawHoliday  $lawHoliday
     * @return \Illuminate\Http\Response
     */
    public function show(LawHoliday $lawHoliday)
    {
        return HandleResponse::indexJson('Gets all law holidays v23.11.01', $lawHoliday);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LawHoliday  $lawHoliday
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LawHoliday $lawHoliday)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LawHoliday  $lawHoliday
     * @return \Illuminate\Http\Response
     */
    public function destroy(LawHoliday $lawHoliday)
    {
        //
    }
}
