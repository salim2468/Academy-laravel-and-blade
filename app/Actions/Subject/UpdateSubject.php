<?php

namespace App\Actions\Subject;

use App\Models\Subject;

class UpdateSubject
{
    /**
     * Update Subject Name
     *
     * @param  Subject  $subject
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute(Subject $subject,array $input = [])
    {  
        $subject =  $subject->update(
            [
                'name' => $input['name'.$subject->id]
            ]
        );
        return $subject;
    }
}
