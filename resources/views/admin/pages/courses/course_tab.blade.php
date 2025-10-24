<div>
    <ul class="nav nav-tabs ">
        <li class="nav-item">
            <a class="nav-link
                c-black
                {{ Request::is('admin/course') ? 'active' : '' }}" 
                aria-current="page"
                href="{{route('course.index')}}">
                Course
            </a>
        </li>
        <li class="nav-item">
            <a 
                class="nav-link
                c-black
                {{ Request::is('admin/category') ? 'active' : '' }}"
                href="{{route('category.index')}}">
                Category
            </a>
        </li>
        <li class="nav-item">
            <a 
                class="nav-link 
                c-black
                {{ Request::is('admin/subject') ? 'active' : '' }}" 
                href="{{route('subject.index')}}">
                Subject
            </a>
        </li>
      </ul>
</div>