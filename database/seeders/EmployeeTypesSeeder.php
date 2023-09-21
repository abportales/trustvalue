<?php

namespace Database\Seeders;

use App\Models\EmployeeType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('employee_types')->truncate();
        EmployeeType::create(['name' => 'Supervisor']);
        EmployeeType::create(['name' => 'Promotor']);
        EmployeeType::create(['name' => 'Edecán']);
    }
}
