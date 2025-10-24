<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top shadow-lg p-3">
  <div class="container-fluid">
    <a class="navbar-brand flex-fill" href="{{route('website.index')}}">Academy</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page" href="{{route('website.index')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('course') ? 'active' : '' }}" href="{{route('website.course')}}">Course</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{route('website.about')}}">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{route('website.contact')}}">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('event') ? 'active' : '' }}" href="{{route('website.event')}}">Event</a>
        </li>
        <li>
          <a href="{{route('login')}}" class="d-sm-none btn btn-secondary bg-dark">Login
          </a>
        </li>
      </ul>
    </div>
    <div>
      <a href="{{route('login')}}" class="d-none d-sm-inline">
        <button class="btn btn-secondary bg-dark">Login</button>
      </a>
    </div>
  </div>
</nav>

