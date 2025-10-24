<nav class="navbar navbar-expand-lg fixed-top bg-dark py-3">
    <div class="container-fluid">
      <a class="navbar-brand c-logo fw-bold" href="{{route('admin.index')}}">Academy</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown" >
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link {{ Request::is('/admin/student/*') ? 'active' : '' }}" aria-current="page" href="{{route('admin.index')}}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Features</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/course') || Request::is('admin/category') || Request::is('admin/subject') ? 'active' : '' }}" href="{{ route('course.index') }}">Courses</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link {{ Request::is('admin/student*') ? 'active':'' }} dropdown-toggle " href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Student
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{route('student.index')}}">Student List</a></li>
              <li><a class="dropdown-item" href="{{route('student.create')}}">Resgister New Student</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Staff
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{route('staff.index')}}">Staff List</a></li>
              <li><a class="dropdown-item" href="{{route('staff.create')}}">Resgister New Staff</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle  {{ Request::is('admin/notice*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Notice
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{route('admin.notice.index')}}">Notice</a></li>
              <li><a class="dropdown-item" href="{{route('admin.notice.create')}}">Add</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle  {{ Request::is('admin/routine*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Routine
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{route('admin.routine.index')}}">Routine</a></li>
              <li><a class="dropdown-item" href="{{route('admin.routine.create')}}">Add</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle  {{ Request::is('admin/routine*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Website
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{route('admin.event.index')}}">Event</a></li>
              <li><a class="dropdown-item" href="{{route('admin.event.create')}}">Add Event</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Profile
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li><a class="dropdown-item" href="{{route('logout')}}">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

