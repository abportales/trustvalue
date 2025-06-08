<?php

namespace Database\Seeders;

use App\Models\Evaluation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EvaluationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('evaluation_questions')->truncate();
        DB::table('evaluations')->truncate();
        Evaluation::storeModel(
            [
                "title" => "Evaluacion useful for test 1",
                "elaborated" => "Gerardo Nava",
                "application_date" => "2025-05-30",
                "receiver_user_id" => [
                    0 => 2
                ],
                "questions" => [
                    0 => [
                        "question" => "Qué es Puig 3.1",
                        "answer_a" => "Una región de España",
                        "answer_b" => "Empujar en inglés",
                        "answer_c" => "Un apellido catalán",
                        "answer_d" => "Un juego de letras",
                        "correct_answer" => "A",
                        "comment" => "Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México",
                    ],
                    1 => [
                        "question" => "Qué es Puig 3.2",
                        "answer_a" => "Una región de España",
                        "answer_b" => "Empujar en inglés",
                        "answer_c" => "Un apellido catalán",
                        "answer_d" => "Un juego de letras",
                        "correct_answer" => "B",
                        "comment" => "Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México",
                    ],
                ]
            ]
        );
        Evaluation::storeModel(
            [
                "title" => "Evaluacion useful for test 2",
                "elaborated" => "Gerardo Nava",
                "application_date" => "2025-05-30",
                "receiver_user_id" => [
                    0 => 3
                ],
                "questions" => [
                    0 => [
                        "question" => "Qué es Puig 3.1 from test2",
                        "answer_a" => "Una región de España",
                        "answer_b" => "Empujar en inglés",
                        "answer_c" => "Un apellido catalán",
                        "answer_d" => "Un juego de letras",
                        "correct_answer" => "A",
                        "comment" => "Es un apellido catalán, el cual nuestra empresa lleva su nombre encargado de comercializar fragancias en México",
                    ],
                ]
            ]
        );
    }
}
