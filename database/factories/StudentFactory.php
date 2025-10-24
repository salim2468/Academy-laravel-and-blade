<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $gender = ['Male', 'Female'];
        $shift = ['Day','Morning'];
        $faculty = ['Physics', 'Biology', 'Management'];
        return [
            'fullName' => $this->faker->name(),
            'gender' => $this->faker->randomElement($gender),
            'mobileNumber' =>  $this->faker->numerify('##########'),
            'temporaryAddress' => $this->faker->address(),
            'permanentAddress' => $this->faker->address(),
            'parentName' => $this->faker->name(),
            'parentMobileNumber' =>  $this->faker->numerify('##########'),
            'faculty' => $this->faker->randomElement($faculty),
            'shift' => $this->faker->randomElement($shift),
            'code' => 'code',
            'grade' => 11,
            'user_id' => User::factory(), 
            'category_id' => Category::inRandomOrder()->first(),
        ];
    }
}
