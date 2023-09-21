<?php

namespace Database\Seeders;

use App\Models\LawHoliday;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawHolidaysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('law_holidays')->truncate();
        LawHoliday::create(['worked_years' => 1, 'days_granted' => 12]);
        LawHoliday::create(['worked_years' => 2, 'days_granted' => 14]);
        LawHoliday::create(['worked_years' => 3, 'days_granted' => 16]);
        LawHoliday::create(['worked_years' => 4, 'days_granted' => 18]);
        LawHoliday::create(['worked_years' => 5, 'days_granted' => 20]);
        LawHoliday::create(['worked_years' => 6, 'days_granted' => 22]);
        LawHoliday::create(['worked_years' => 7, 'days_granted' => 22]);
        LawHoliday::create(['worked_years' => 8, 'days_granted' => 22]);
        LawHoliday::create(['worked_years' => 9, 'days_granted' => 22]);
        LawHoliday::create(['worked_years' => 10, 'days_granted' => 22]);
        LawHoliday::create(['worked_years' => 11, 'days_granted' => 24]);
        LawHoliday::create(['worked_years' => 12, 'days_granted' => 24]);
        LawHoliday::create(['worked_years' => 13, 'days_granted' => 24]);
        LawHoliday::create(['worked_years' => 14, 'days_granted' => 24]);
        LawHoliday::create(['worked_years' => 15, 'days_granted' => 24]);
        LawHoliday::create(['worked_years' => 16, 'days_granted' => 26]);
        LawHoliday::create(['worked_years' => 17, 'days_granted' => 26]);
        LawHoliday::create(['worked_years' => 18, 'days_granted' => 26]);
        LawHoliday::create(['worked_years' => 19, 'days_granted' => 26]);
        LawHoliday::create(['worked_years' => 20, 'days_granted' => 26]);
        LawHoliday::create(['worked_years' => 21, 'days_granted' => 28]);
        LawHoliday::create(['worked_years' => 22, 'days_granted' => 28]);
        LawHoliday::create(['worked_years' => 23, 'days_granted' => 28]);
        LawHoliday::create(['worked_years' => 24, 'days_granted' => 28]);
        LawHoliday::create(['worked_years' => 25, 'days_granted' => 28]);
        LawHoliday::create(['worked_years' => 26, 'days_granted' => 30]);
        LawHoliday::create(['worked_years' => 27, 'days_granted' => 30]);
        LawHoliday::create(['worked_years' => 28, 'days_granted' => 30]);
        LawHoliday::create(['worked_years' => 29, 'days_granted' => 30]);
        LawHoliday::create(['worked_years' => 30, 'days_granted' => 30]);
        LawHoliday::create(['worked_years' => 31, 'days_granted' => 32]);
        LawHoliday::create(['worked_years' => 32, 'days_granted' => 32]);
        LawHoliday::create(['worked_years' => 33, 'days_granted' => 32]);
        LawHoliday::create(['worked_years' => 34, 'days_granted' => 32]);
        LawHoliday::create(['worked_years' => 35, 'days_granted' => 32]);
    }
}
