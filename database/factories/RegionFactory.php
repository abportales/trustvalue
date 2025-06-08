<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Region>
 */
class RegionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        static $brands = null;
        static $index = 0;

        if ($brands === null) {
            $brands = Brand::pluck('id')->sort()->values(); // ordenados por ID ascendente
        }

        $brand_id = $brands[$index];
        $index++;

        return [
            'name' => $this->faker->state(),
            'brand_id' => $brand_id,
            'description' => $this->faker->catchPhrase(),
        ];
    }
}
