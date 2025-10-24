<?php

namespace App\Actions\Subject;

use App\Models\Subject;

class CreateSubject
{
    /**
     * @param  array  $inputs
     */
    public function execute(array $inputs = [])
    {   
        $subject =  Subject::create(
            $inputs
        );
        $subject->categories()->attach($inputs['category_id'],['class' => $inputs['class']]);
        return $subject;
    }
}
