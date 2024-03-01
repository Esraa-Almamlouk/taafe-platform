<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Patient::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->lastName,
            'last_name' => $this->faker->lastName,
            'birthdate' => $this->faker->date,
            'gender' => $this->faker->randomElement(['male', 'female']),
            'marital_status' => $this->faker->randomElement(['single', 'married', 'divorced', 'widowed']),
            'employment_status' => $this->faker->randomElement(['employed', 'unemployed']),
            'address' => $this->faker->address,
            'primary_phone' => $this->faker->phoneNumber,
            'secondary_phone' => $this->faker->phoneNumber,
            'blood_type' => $this->faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'blood_pressure' => $this->faker->boolean,
            'diabetes' => $this->faker->boolean,
            'diabetes_type' => $this->faker->randomElement(['type 1', 'type 2']),
            'allergies' => $this->faker->boolean,
            'allergies_description' => $this->faker->sentence,
            'current_medication' => $this->faker->sentence,
            'cancer_type' => $this->faker->randomElement(['breast', 'lung', 'prostate', 'colorectal', 'skin', 'other']),
            'cancer_stage' => $this->faker->randomElement(['stage 1', 'stage 2', 'stage 3', 'stage 4']),
            'diagnosis_date' => $this->faker->date,
            'treatment_plan' => $this->faker->randomElement(['chemotherapy', 'radiotherapy', 'surgery', 'other']),
            'medical_reports' => $this->faker->text,
            'status' => $this->faker->randomElement(['active', 'inactive', 'pending']),
        ];
    }
}
