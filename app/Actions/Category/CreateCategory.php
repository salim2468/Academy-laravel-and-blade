<?php

namespace App\Actions\Category;

use App\Models\Category;

class CreateCategory
{
    /**
     * @param  array  $inputs
     */
    public function execute(array $inputs = [])
    {   
        $expense =  Category::create(
            $inputs
        );
        return $expense;
    }
}
