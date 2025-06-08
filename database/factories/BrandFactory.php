<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        /**
         * Se hace que la marca 1 este ligada a la compñia 1 para facilitar las pruebas
         */
        static $names = [
            'Apple',
            'Microsoft',
            'CocaCola',
            'IBM',
            'Google',
            'McDonalds'
        ];

        static $companyIds = null;
        static $index = 0;

        if ($companyIds === null) {
            $companyIds = Company::pluck('id')->sort()->values(); // ordenados por ID ascendente
        }

        $companyId = $companyIds[$index];
        $index++;

        return [
            'name' => $names[$this->faker->unique()->numberBetween(0, count($names) - 1)],
            'company_id' => $companyId,
            'description' => $this->faker->realText(50),
            'color' => $this->faker->hexColor(),
        ];
    }
}
