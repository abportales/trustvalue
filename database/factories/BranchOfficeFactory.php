<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BranchOffice>
 */
class BranchOfficeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        static $regionIds = null;
        static $index = 0;

        if ($regionIds === null) {
            $regionIds = Region::pluck('id')->sort()->values(); // ordenados por ID ascendente
        }

        $regionIndex = intdiv($index, 2); // cambia cada 2 registros

        if ($regionIndex >= $regionIds->count()) {
            $regionIndex = $regionIds->count() - 1; // para evitar overflow si generas más de los disponibles
        }

        $regionId = $regionIds[$regionIndex];

        $index++;

        return [
            'name' => $this->faker->streetName(),
            'number' => $this->faker->numberBetween(1000, 9000),
            'region_id' => $regionId,
            'full_address' => $this->faker->address(),
            'latitude' => $this->faker->latitude(-90, 90),
            'longitude' => $this->faker->longitude(-180, 180),
        ];
    }
}
