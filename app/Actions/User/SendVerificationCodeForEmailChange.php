<?php

namespace App\Actions\User;

use App\Mail\EmailChangeVerificationCode;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendVerificationCodeForEmailChange
{
    /**
     * @param  array  $inputs
     * @return \Illuminate\Http\Response
     */
    public function execute()
    {  
        $maxAttempts = 3;
        // time in minutes
        $timeOutDuration = 1;
        $user = auth()->user();
        
        if ($user->invalid_code_count >= $maxAttempts && !$user->last_attempted_at->addMinutes($timeOutDuration)->isPast()) {
            return response(['error' => 'Invalid code exceeded more that 3 times, try after 10 minutes'], 429);
        }

        try {
            $user = auth()->user();
            $user->changed_email_verification_code = $this->generateVerificationCode();
            Mail::to($user->email)->send(new EmailChangeVerificationCode($user));
            $user->save();
            return response(['data' => 'Sucess'],200);  
        } catch(\Exception $e) {
            Log::error($e->getMessage());
            return response(['error' => 'Somethig went wrong, please try again'], 500);
        }
    }

    private function generateVerificationCode()
    {
        return random_int(111111, 999999);
    }
}
