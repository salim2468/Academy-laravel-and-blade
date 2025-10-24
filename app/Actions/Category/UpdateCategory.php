<?php

namespace App\Actions\Category;

use App\Models\Category;

class UpdateCategory
{
    /**
     * Update Category Name
     *
     * @param  Category  $category
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute(Category $category,array $input = [])
    {  
        $category =  $category->update(
            [
                'name' => $input['name'.$category->id]
            ]
        );
        return $category;
    }
}
