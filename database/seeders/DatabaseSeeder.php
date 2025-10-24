<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        
        // \App\Models\User::factory(10)->create();
        // this will seed data in student table along with user table (setup inside StudentFactory) 
        \App\Models\Student::factory(2)->create();

    }
}
