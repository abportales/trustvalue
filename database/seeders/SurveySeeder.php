<?php

namespace Database\Seeders;

use App\Models\Survey;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('surveys')->truncate();
        Survey::reguard(); // Solo permitira guardar los campos que esten en fillable
        Survey::storeModel([
            'name' => 'Encuesta de prueba EmuIos',
            'receiver_user_id' => [2],
            'question' => [
                '0' => ['name' => '¿Comprendisten el funcionamiento de la app?', 'is_boolean' => 1],
                '1' => ['name' => '¿en escala del 1 al 10, que tanto entendiste?', 'is_boolean' => 0],
            ]
        ]);
    }
}
