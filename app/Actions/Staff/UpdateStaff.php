<?php

namespace App\Actions\Staff;

use App\Models\Staff;

class UpdateStaff
{
    /**
     * @param  Staff  $staff
     * @param  array  $inputs
     * @return \Illuminate\Http\Response
     */
    public function execute(Staff $staff, array $inputs)
    {   
        $staff = $staff->update($inputs);

        return $staff;
    }
}
