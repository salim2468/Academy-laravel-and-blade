
@extends("student.layouts.master")
@section('content')
<div class=" bg-color w-100 page-block">
  <div class="page-block_title">
    <span>Documents</span>
  </div>

  <div class="page-block_inner">
    <div class="row">
      @foreach ($documents as $doc)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="c-shadow g-2 my-2 c-pointer c-opacity">
        <img src="{{asset($doc->image_path)}}" alt="" class="h-200p object-fit-contain" style="width:-webkit-fill-available">
        <div class="d-flex justify-content-between align-items-center mx-1 border-top mt-1 py-2">
          <p class="m-0 p-0 text-center text-s">{{$DOCUMENT_TYPES[$doc->document_type]}}</p>
          <span class="material-symbols-outlined" data-bs-toggle="dropdown">
            more_vert
          </span>
          <ul class="dropdown-menu rounded-0">
            <form action="">
              <li><button class="dropdown-item" type="button">Print</button></li>
            </form>
            <form action="{{ route('document.destroy', $doc->id) }}" method="POST">
              @csrf
              @method('DELETE')
              <li><button class="dropdown-item" type="submit">Edit</button></li>
            </form>
          </ul>
        </div>
      </div>
      </div>
      @endforeach
    </div>

    <span>Note:</span>
    <ul class="text-m">
      <li>Please upload all required doucments mention below.</li>
      <ol>
        <li>Citizen Ship photo (both front and back side).</li>
        <li>SLC/SEE Certificate.</li>
        <li>SLC Marksheet.</li>
        <li>Character Certificate.</li>
      </ol>
      <li>Requst for permission to upload document if no permission.</li>
    </ul>

  </div>
</div>
@endsection
