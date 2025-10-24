
@extends("student.layouts.master")
@section('content')

  <div class=" bg-color w-100 page-block">
    <div class="page-block_title">
      <span>Student Dashboard</span>
    </div>
    <div class="page-block_inner ">
      {{-- welcome section --}}
      <div class="my-1 p-4 rounded-2 bg-main color-white position-relative overflow-hidden">
          <span class="circle-sm left-n1 top-n1">
          </span>
          <span class="circle-sm bottom-n1 right-n1">
          </span>
          <span class="fw-medium text-xxl">
            Welcome Back, Tom
          </span>
          <p class="text-s fw-light">
            All your school management tools are here—track student progress, manage teacher assignments, and more with ease.  
          </p>
      </div>
      
      <div class="d-flex flex-wrap w-100 mt-2" style="max-height:20rem; gap:0.5rem">
        {{-- routine section  --}}
        @include('student.components.dashboard.routine_component')
        {{-- notice section --}}
        @include('common.notice_component')
      </div>
    </div>
  </div>
@endsection
