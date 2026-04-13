<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'class_id' => StudentClass::inRandomOrder()->first()->id,
            'status_id' => StudentStatus::inRandomOrder()->first()->id,
            
            'regno' => 'STU-'. fake()->unique()->numberBetween(1000, 9999),
            'surname' => fake()->lastName(),
            'othernames' => fake()->firstName() . ' ' . fake()->lastName(),
            'gender' => fake()->randomElement(['Male', 'Female']),
            
        ];
    }
}
