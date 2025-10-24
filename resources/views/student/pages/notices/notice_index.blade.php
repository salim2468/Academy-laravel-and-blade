@extends("student.layouts.master")
@section('content')
<div class=" bg-color w-100 page-block position-relative">
  
  <div class="page-block_title">
    <span>Notice</span>
  </div>
  <div class="page-block_inner ">
    @if(session('imageSucessMsg'))
      <div class="alert alert-success alert-dismissible fade show w-250p position-absolute right-2 top-2 text-s" role="alert">
         {{ session('imageSucessMsg') }}
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
         </button>
      </div>
    @endif
    @include('common.notice')
  </div>

</div>
@endsection
