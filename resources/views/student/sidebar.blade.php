<nav class="sidebar">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link {{ Route::currentRouteName() == 'student.dashboard' ? 'active' : '' }}" href="{{route('student.dashboard')}}">Dashboard</a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Request::is('student/document*') ? 'active' : '' }}">Documents</a>
      <ul class="sub-nav-item">
        <li class="sub-item">
          <a class="sub-nav-link" aria-current="page" href="{{route('student.document.show',['studentId'=>Auth::user()->id])}}">View</a>
        </li>
        <li class="sub-item">
          <a class="sub-nav-link" aria-current="page" href="{{route('student.document.create')}}">Upload</a>
        </li>
      </ul>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#">Marks</a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{Request::is('student/notice*') ? 'active' : ''}}" href="{{route('student.notice.index')}}">
        Notice
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#">Library</a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{Request::is('student/setting*') ? 'active' : '' }}">Setting</a>
      <ul class="sub-nav-item">
        <li class="sub-item">
          <a class="sub-nav-link" aria-current="page" href="{{route('student.profile')}}">Profile</a>
        </li>
        <li class="sub-item">
          <a class="sub-nav-link" aria-current="page" href="{{route('student.account')}}">Account</a>
        </li>
        <li class="sub-item">
          <a class="sub-nav-link" aria-current="page" href="#">FAQ</a>
        </li>

      </ul>
    </li>
    <li class="nav-item bg-main color-white mt-2">
      <a class="nav-link" href="{{route('logout')}}">Logout</a>
    </li>
  </ul>
</nav>

<script>
   let navLinks = document.querySelectorAll(".nav-link");
    navLinks.forEach(link => {
      console.log('link',link);
      link.addEventListener("click", function(e) {
        let parentLi = e.target.parentElement;
        console.log('parentLi', parentLi);
        parentLi.classList.toggle("showMenu");
      });
    });
    const toggler = document.querySelector(".navbar-toggler")
    if(toggler) {
      toggler.addEventListener("click", function(){
        const sideBar =  document.querySelector('.sidebar');
        if (sideBar.style.display === "none" || sideBar.style.display === "") {
              sideBar.style.display = "block";
              sideBar.style.position = "absolute";
            } else {
              sideBar.style.display = "none";
            }
      });
    }

</script>

