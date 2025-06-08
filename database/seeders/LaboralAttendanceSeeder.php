<?php

namespace Database\Seeders;

use App\Models\BranchOffice;
use App\Models\LaboralAttendance;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaboralAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('laboral_attendances')->truncate();
        $branch_office = BranchOffice::find(1);
        LaboralAttendance::create([
            'start_work_day' => now()->toDateTimeString(), //"2025-06-05 14:25:36"
            'user_id' => 1,
            'branch_office_id' => 1,
            'latitude' => $branch_office->latitude,
            'longitude' => $branch_office->longitude,
        ]);
        LaboralAttendance::create([
            'start_work_day' => now()->toDateTimeString(), //"2025-06-05 14:25:36"
            'user_id' => 2,
            'branch_office_id' => 1,
            'latitude' => $branch_office->latitude,
            'longitude' => $branch_office->longitude,
        ]);
    }
}
