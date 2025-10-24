<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::create([
            'name' => 'Physics',
        ]);
        Category::create([
            'name' => 'Biology',
        ]);
        Category::create([
            'name' => 'Management',
        ]);        
        Category::create([
            'name' => 'Humanities',
        ]);  
    }
}
