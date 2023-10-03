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
        EmployeeType::create(['name' => 'Promotor/Asesor', 'description' => 'Personal fijo en una tienda; Todo personal fijo a una tienda, puede ser semana completa, de fines de semana, o jornadas de medio día']);
        EmployeeType::create(['name' => 'Rotativo', 'description' => 'Personal que visita / atiende mas de una tienda; Es el personal que visita un rol de tiendas a la semana mes, SOLO VISITA UNA TIENDA AL DIA']);
        EmployeeType::create(['name' => 'Mercaderista', 'description' => 'Personal con muchas tiendas; Visita de 3 a 5 tiendas diario']);
        EmployeeType::create(['name' => 'Eventual/Programa', 'description' => 'Personal fijo a una sola tienda; Como el nombre lo dice es eventual, puede cubrir por una semana una tienda y pertenecer a una marca, y la siguiente semana puede estar en otra tienda y estar apoyando una marca distinta']);
        EmployeeType::create(['name' => 'Supervisor', 'description' => 'Líder de un equipo; Visita solo a su equipo sin tener una tienda fija, puede tener muchas tiendas, personal a su cargo y puede abarcar incluso dos estados']);
    }
}
