<?php

namespace App\Actions\User;

use App\Mail\StudentEmailVerificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VerifyVerificationCodeForEmailChange
{
    /**
     * @param  array  $input
     * @return \Illuminate\Http\Response
     */
    public function execute($input)
    {  
        try {
            $user = auth()->user();
            $code = $input['code'];
            $maxAttempts = 3;

            if ($user->invalid_code_count >= $maxAttempts && !$user->last_attempted_at->addMinutes(1)->isPast()) {
                return response(['error' => 'Invalid code exceeded more that 3 times, try after 10 minutes'], 429);
            }
            
            if ($user->invalid_code_count >= $maxAttempts) {
                $user->invalid_code_count = 0;
            }

            $user->last_attempted_at = now();

            if($code === $user->changed_email_verification_code ) {
                $user->is_email_verified = 0;
                $user['email_verification_code'] = sha1(time());
                $user->invalid_code_count = 0;
                $user->save();
                Mail::to($user->email)->send(new StudentEmailVerificationMail($user));
                return response(['data' => 'Email Successfully Changed'], 200);
            } else {
                $user->invalid_code_count++;
                $user->save();
                return response(['error' => 'Invalid code.'], 500);
            }
        } catch(\Exception $e) {
            Log::error($e->getMessage());
            return response(['error' => 'Somethig went wrong, please try again'], 500);
        }
    }
}
