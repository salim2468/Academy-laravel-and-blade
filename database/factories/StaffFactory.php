<?php

namespace Database\Factories;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $gender = ['Male', 'Female'];
        $employmentType = ['Day','Morning'];
        $jobRole = ['Physics', 'Biology', 'Management'];
        $qualification = ['Bachelor', 'Master', 'Phd'];

        return [
            'fullName' => $this->faker->name(),
            'gender' => $this->faker->randomElement($gender),
            'mobile_number' =>  $this->faker->numerify('##########'),
            'temporary_address' => $this->faker->address(),
            'permanent_address' => $this->faker->address(),
            'employment_type' => $this->faker->randomElement($employmentType),
            'job_role' => $this->faker->randomElement($jobRole),
            'qualification' => $this->faker->randomElement($qualification),
            'joined_date' => now(),
            'salary' => $this->faker->numberBetween(2000, 40000),
            'years_of_experience' => $this->faker->numberBetween(1, 4),
            'dob' => now(),
            'user_id' => User::factory(), 
            'subject_id' => Subject::inRandomOrder()->first(),
        ];
    }
}
