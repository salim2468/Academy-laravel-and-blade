<?php

namespace App\Actions\Staff;

use App\Models\Staff;

class CreateStaff
{
    public function execute($input)
    {   
        $staff =  Staff::create($input);
        return $staff;
    }
}
