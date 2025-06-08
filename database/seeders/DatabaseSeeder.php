<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RolesSeeder::class);
        $this->call(LawHolidaysSeeder::class);

        // <<<<< starts seeder just for testing >>>>
        if (env('APP_ENV') == 'local') {
            $this->call(CompaniesSeeder::class);
            $this->call(EvaluationSeeder::class);
            $this->call(ProductsSeeder::class);
            $this->call(BrandsSeeder::class);
            $this->call(RegionsSeeder::class);
            $this->call(BranchOfficesSeeder::class);
            $this->call(EmployeeTypesSeeder::class);
        }
        $this->call(UsersSeeder::class);
         if (env('APP_ENV') == 'local') {
            $this->call(LaboralAttendanceSeeder::class);
            $this->call(SurveySeeder::class);
        }
    }
}
