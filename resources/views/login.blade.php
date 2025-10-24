<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth-style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/text-style.css') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

</head>
<body class="bg-color">
    <div class="container d-flex flex-wrap shadow-lg my-5 p-0">
        <div class="box  d-none d-xl-block">
            <img src="https://plus.unsplash.com/premium_photo-1664110691200-0d37f5d0aea5?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8c2Nob29sJTIwYmFja2dyb3VuZHxlbnwwfHwwfHx8MA%3D%3D" 
            class="object-fit-fill"
            style="height: -webkit-fill-available"
            width="100%"
            height="450px"
            alt="">
        </div>
        <div class="box-20 p-5 bg-white">
            <form action="/login" method="POST" class="d-flex flex-column">
                @csrf
                <h4 class="mb-5"><a class="mb-5 text-decoration-none c-black" href="{{route('website.index')}}">Academy</a></h4>
                <span class="fw-bold text-xl mb-3 c-primary">Login</span>
                @if (session('err'))
                    <div class="error-bg">
                        {{ session('err') }}
                    </div>
                @endif
                <label> Email</label>
                <input type="text" name="email"/>
                @error('email')
                    <div>
                        <li class="error-text">
                            {{$message}}
                        </li>
                    </div>
                    @enderror
                <label> Password</label>
                <input type="text" name="password"/>
                @error('password')
                    <div >
                        <li class="error-text">
                            {{$message}}
                        </li>
                    </div>
                    @enderror
                <button
                    id="loginBtn"
                    class="
                        btn btn-secondary border-0 rounded-0 my-1 py-3 
                        d-flex justify-content-center align-items-center
                        ">
                    <span id="loginBtnText" class="m-1">
                        Login
                    </span>
                    <div id="loader" 
                        class="spinner-border position-relative" style="display: none">
                        <span  
                            class="visually-hidden">
                            Loading...
                        </span>
                    </div>                      
                </button>
                {{-- <a href="{{route('register')}}">Create a account</a> --}}
            </form>
        </div>
    </div>
</body>
<script>
    const loginBtn = document.getElementById('loginBtn');
    const loader = document.getElementById('loader');
    const loginBtnText = document.getElementById('loginBtnText');
    loginBtn.addEventListener('click',() => {
        loader.style.display = 'inline-block';
        loginBtnText.style.display = 'none'
    });

</script>
</html>