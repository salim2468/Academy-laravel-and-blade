<?php

namespace App\Actions\ProgramEvent;

use App\Models\ProgramEvent;

class UpdateProgramEvent
{
    /**
     * Update ProgramEvent Name
     *
     * @param  ProgramEvent  $programEvent
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute(ProgramEvent $programEvent,array $input = [])
    {  
        $programEvent =  $programEvent->update(
            [
                'name' => $input['name'.$programEvent->id]
            ]
        );
        return $programEvent;
    }
}
