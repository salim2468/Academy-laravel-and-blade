<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Academy</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/size-style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/text-style.css') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<style>
</style>
<body>
    <div class="d-flex align-items-center justify-content-center mt-5">
        <div class="d-flex flex-column align-items-center justify-content-center p-5 rounded  popup-bg">
            <h4>Academy</h4>
            <p>Email Not Verified Yet. </p>
            <img src="https://img.freepik.com/premium-vector/email-envelope-concept_34259-135.jpg?w=826" height="80" class="rounded-circle">
            <p class="text-m"> Please verify email or resend email verification.</p>
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1">Email</span>
                <input type="text" class="form-control" value="{{$email ?? 'No email'}}" aria-label="Username" aria-describedby="basic-addon1">
            </div>
            <a href="{{ route('emailVerificationResend') }}" class="btn btn-secondary">Resend Verification Mail</a>
        </div>
    </div>

</body>
</html>