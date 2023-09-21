<?php

namespace Database\Factories;

use App\Models\BranchOffice;
use App\Models\EmployeeType;
use App\Models\Segment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $birth_date = now()->subYears(rand(18, 70))->subDays(rand(0, 150))->addDays(rand(0, 150));
        $start_date = now()->subYears(rand(0, 10))->subDays(rand(0, 364));
        $branch_office = BranchOffice::all()->random(1)->first();

        return [
            'name' => $this->faker->name(),
            'surnames' => $this->faker->lastName() . ' ' . $this->faker->lastName(),
            'username' => $this->faker->unique()->userName(),
            'password' => 'atv', // password
            'employee_type_id' => EmployeeType::all()->random(1)->first()->id,
            'cell_phone_number' => $this->faker->tollFreePhoneNumber(),
            'birthdate' => $birth_date,
            'start_date' => $start_date,
            'branch_office_id' => $branch_office->id,
            'branch_office_number' => $branch_office->number,
            'segment' => $this->faker->word(2),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
