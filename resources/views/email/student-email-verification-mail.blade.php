@component('mail::message')
Email Verification Mail

Dear Students, 
Your email is {{$emailData->email}}
Please verify the email by clicking the following link.
@component('mail::button', ['url' => 'http://127.0.0.1:8000/verify?code='.$emailData->email_verification_code])
Verify
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
