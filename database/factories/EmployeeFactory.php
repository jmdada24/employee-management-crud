<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'employee_code' => fake()->unique()->bothify('EMP-###'),
            'position' => fake()->jobTitle(),
            'salary' => fake()->randomFloat(2, 10000, 100000),
            
            ];
    }
}
