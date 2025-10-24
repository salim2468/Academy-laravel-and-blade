<?php

namespace App\Actions\ProgramEvent;

use App\Models\ProgramEvent;

class CreateProgramEvent
{
    /**
     * @param  array  $inputs
     */
    public function execute(array $inputs = [])
    {   
        $expense =  ProgramEvent::create(
            $inputs
        );
        return $expense;
    }
}
