<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProgramEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\ProgramEvent::factory(5)->create();
    }
}
