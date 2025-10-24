<?php

namespace App\Actions\Notice;

use App\Models\Notice;

class CreateNotice
{
    /**
     * @param  array  $inputs
     */
    public function execute(array $inputs = [])
    {   
        $expense =  Notice::create(
            $inputs
        );
        return $expense;
    }
}
