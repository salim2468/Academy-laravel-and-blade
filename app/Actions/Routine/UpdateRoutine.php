<?php

namespace App\Actions\Routine;

use App\Models\Routine;

class UpdateRoutine
{
    /**
     * Update Category Name
     *
     * @param  Routine  $category
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute(Routine $routine,array $input = [])
    {  
        $routine =  $routine->update($input);
        
        return $routine;
    }
}
