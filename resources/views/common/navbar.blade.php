<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top shadow-lg p-3">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" >
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand" href="{{route('student.dashboard')}}">Academy</a>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav">
          {{-- <li class="nav-item">
            <a class="nav-link" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Features</a>
          </li> --}}
        </ul>
      </div>
      <div class="d-flex align-items-center">
        <img 
          src="{{Auth::user()->profile_path ?  asset(Auth::user()->profile_path) : 'https://media.istockphoto.com/id/1337144146/vector/default-avatar-profile-icon-vector.jpg?s=612x612&w=0&k=20&c=BIbFwuv7FxTWvh5S3vB6bkT0Qv8Vn8N5Ffseq84ClGI='}}" 
          alt="" 
          class="h-30p w-30p rounded-circle bg-main m-1 border">
          <span class="d-none d-sm-block">
            @if (Auth::user()->role === 'staff') 
              {{ Auth::user()->staff->full_name }}
            @else
              {{ Auth::user()->student->fullName }}
            @endif
          </span>
      </div>
    </div>
  </nav>