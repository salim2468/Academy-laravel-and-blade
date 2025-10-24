<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;

class UserAndStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::factory(2)->has(Student::factory())->create();
        // OR
        // User ::factory()->has(Student::factory())->count(5)->create();
    }
}
