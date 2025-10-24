
@extends("student.layouts.master")
@section('content')
<div class=" bg-color w-100 page-block position-relative">
  <div class="page-block_title">
    <span>Documents  
      @if($documents->count() > 0) 
        Update 
      @else 
        Upload 
      @endif
    </span>
  </div>

  <div class="page-block_inner ">
    @if(session('imageSucessMsg'))
      <div class="alert alert-success alert-dismissible fade show w-250p position-absolute right-2 top-2 text-s" role="alert">
         {{ session('imageSucessMsg') }}
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endif
    <div>
      @if($documents->count() > 0)
        <form 
          action="{{ route('document.updateDocument', ['userId' => $userId]) }}" 
          enctype="multipart/form-data" 
          method="POST">
          @method('PUT')
      @else
        <form 
          action="{{ route('document.uploadDocument', ['userId' => $userId]) }}" 
          enctype="multipart/form-data"
          method="POST">
      @endif
          @csrf

          <div class="mb-3">
            <label for="formFile" class="form-label">Front side:</label>
            <input class="form-control c-input" type="file" id="formFile0" name="citizenShipFrontSide" >
            @error('citizenShipFrontSide')
            <div class="error-text">{{ $message }}</div>
            @enderror
            <img id="imgPreview0" src="" alt="" class="c-img-preview" />
          </div>
          <div class="mb-3">
            <label for="formFile" class="form-label">Back side:</label>
            <input class="form-control c-input" type="file" id="formFile1" name="citizenShipBackSide" >
            <img id="imgPreview1" src="" alt="" class="c-img-preview"/>
            @error('citizenShipBackSide')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="formFile" class="form-label">SLC Certificate</label>
            <input class="form-control c-input" type="file" id="formFile2" name="sCertificate" >
            <img id="imgPreview2" src="" alt="" class="c-img-preview"/>
            @error('sCertificate')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="formFile" class="form-label">SLC MarkSheet</label>
            <input class="form-control c-input" type="file" id="formFile3" name="sMarksheet" >
            <img id="imgPreview3" src="" alt="" class="c-img-preview"/>
            @error('sMarksheet')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="formFile" class="form-label">Character Certificate</label>
            <input class="form-control c-input" type="file" id="formFile4" name="cCertificate" >
            <img id="imgPreview4" src="" alt="" class="c-img-preview"/>
            @error('cCertificate')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn btn-primary mb-3 bg-main"> @if($documents->count() > 0) Update @else Upload @endif</button>
        </form>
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

<script>
  window.addEventListener('DOMContentLoaded', function() {
    const imageChange = document.querySelectorAll('[id^="formFile"]');
    imageChange.forEach(function(input,index) {
      input.addEventListener('change', function(event) {
          onImageChange(event,index);
      });
    });
  });

  function onImageChange(event, index) {
    const imagePreview = document.getElementById(`imgPreview${index}`);
    const input = event.target;
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          imagePreview.src = e.target.result;
          imagePreview.style.display = 'block';
        }
      reader.readAsDataURL(input.files[0]);
      }
  }   
</script>
