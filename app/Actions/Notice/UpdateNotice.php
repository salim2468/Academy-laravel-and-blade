<?php

namespace App\Actions\Notice;

use App\Models\Notice;

class UpdateNotice
{
    /**
     * Update notice
     *
     * @param  notice  $notice
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute(Notice $notice,array $input = [])
    {  
        $notice =  $notice->update($input);
        return $notice;
    }
}
