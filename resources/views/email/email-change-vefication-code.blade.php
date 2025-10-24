@component('mail::message')
Verification Code For Email Change.

Dear {{ $user->email }},
<br>
You have requested to change your email address, for that use the following verification code.
<br>
{{$user->changed_email_verification_code}}
<br>
<br>
Thanks,<br>
{{ config('app.name') }}
@endcomponent
