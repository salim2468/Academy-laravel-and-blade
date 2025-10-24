@extends("admin.layouts.master")

@section('content')
<div class="container">
    @include("admin.pages.courses.course_tab")
    <div class="page-block">
        @yield('course-content')
    </div>
</div>
@endsection
