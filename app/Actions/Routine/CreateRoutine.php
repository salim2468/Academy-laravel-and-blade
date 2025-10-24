<?php

namespace App\Actions\Routine;

use App\Models\Routine;

class CreateRoutine
{
    /**
     * @param  array  $inputs
     */
    public function execute(array $inputs = [])
    {   
        $routine =  Routine::create(
            $inputs
        );
        return $routine;
    }
}
