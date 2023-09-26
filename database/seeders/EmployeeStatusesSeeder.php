<?php

namespace Database\Seeders;

use App\Models\EmployeeStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeStatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('employee_statuses')->truncate();
        EmployeeStatus::create(['name' => 'Trabajando', 'description' => 'El empleado registro asistencia y sigue en su jornada laboral']);
        EmployeeStatus::create(['name' => 'Trabajado', 'description' => 'El empleado registro asistencia y fin de su jornada laboral']);
        EmployeeStatus::create(['name' => 'Inasistencia', 'description' => 'El empleado no presento asistencia el día de hoy y no esta justificada su falta']);
        EmployeeStatus::create(['name' => 'Permiso', 'description' => 'El empleado tiene permiso de no registrar asistencia el día de hoy']);
        EmployeeStatus::create(['name' => 'Vacaciones', 'description' => 'El empleado goza de su período de vacaciones']);
    }
}
