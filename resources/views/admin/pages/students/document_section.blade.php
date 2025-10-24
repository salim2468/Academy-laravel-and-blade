<style>
  .c-doc-img {
    width: 300px;
    height: 200px;
    object-fit: cover;
  }
  .carousel-control-prev, .carousel-control-next {
    filter: invert(100%);
  }
  #imgViewModal {
    --bs-modal-width: 800px;
  }
  .modal-body {
    background: lightblue
  }
  .c-img-preview {
    height: 100px;
    width: 140px;
    display: none;
    object-fit: contain;
    margin: 8px;
    background: #bae5ff
  }
</style>
<div class="mt-2">
  <h5 class="page-block_title title-border">Document Section</h5>

  <div class="accordion  accordion-flush mb-5" id="accordionFlushExample">
    {{-- First Accordion Item --}}
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
          <span class="material-symbols-outlined">
            upload
          </span>
          <span class="ms-1">Upload/Update Document</span>           
        </button>
      </h2>
      <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
          @if($student->user->document->count() > 0)
            Update Document
            <form action="{{ route('document.updateDocument', ['userId' => $student->user->id]) }}" enctype="multipart/form-data" method="POST">
              @method('PUT')
          @else
            Upload Document
            <form action="{{ route('document.uploadDocument', ['userId' => $student->user->id]) }}" enctype="multipart/form-data" method="POST">
          @endif
              @csrf
              <div class="mb-3">
                <label for="formFile" class="form-label">Front side:</label>
                <input class="form-control" type="file" id="formFile0" name="citizenShipFrontSide" >
                <img id="imgPreview0" src="" alt="" class="c-img-preview" />
                @error('citizenShipFrontSide')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="formFile" class="form-label">Back side:</label>
                <input class="form-control" type="file" id="formFile1" name="citizenShipBackSide" >
                <img id="imgPreview1" src="" alt="" class="c-img-preview"/>
                @error('citizenShipBackSide')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="formFile" class="form-label">SLC Certificate</label>
                <input class="form-control" type="file" id="formFile2" name="sCertificate" >
                <img id="imgPreview2" src="" alt="" class="c-img-preview"/>
                @error('sCertificate')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="formFile" class="form-label">SLC MarkSheet</label>
                <input class="form-control" type="file" id="formFile3" name="sMarksheet" >
                <img id="imgPreview3" src="" alt="" class="c-img-preview"/>
                @error('sMarksheet')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="formFile" class="form-label">Character Certificate</label>
                <input class="form-control" type="file" id="formFile4" name="cCertificate" >
                <img id="imgPreview4" src="" alt="" class="c-img-preview"/>
                @error('cCertificate')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <button type="submit" class="btn btn-primary btn-main mb-3"> @if($student->user->document->count() > 0) Update @else Upload @endif</button>
          </form>
          
        </div>
      </div>
    </div>
    {{-- Second Accordion Item --}}
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
          <span class="material-symbols-outlined">
            id_card
          </span>
         <span class="ms-1">CitizenShip</span>
          </button>
      </h2>
      <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
          @forelse($studentDocument['citizenship'] as $index => $doc)
            <div class="d-flex flex-column d-inline-flex align-items-center shadow-sm">
              <img src="{{ asset($doc->image_path) }}" alt="Image" class="c-doc-img" data-bs-toggle="modal" data-bs-target="#imgViewModal" onclick="onImageClicked({{$loop->index}})">
              <div class="d-flex justify-content-between w-100 bg-light-secondary mt-1 px-1 py-2">
                <span>{{ $documentType[$doc->document_type] }}</span>
                <div class="dropdown">
                  <span class="material-symbols-outlined" data-bs-toggle="dropdown">
                    more_vert
                  </span>
                  <ul class="dropdown-menu">
                    <form action="">
                      <li><button class="dropdown-item" type="button">Print</button></li>
                    </form>
                    <form action="{{ route('document.destroy', $doc->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <li><button class="dropdown-item" type="submit">Remove</button></li>
                    </form>
                  </ul>
                </div>
              </div>
            </div>
          @empty
            No DATA
          @endforelse
        </div>
      </div>
    </div>

    {{-- Third Accordion Item --}}
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
          <span class="material-symbols-outlined">
            article
          </span>
          <span class="ms-1"> SLC </span>
        </button>
      </h2>
      <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
          @forelse($studentDocument['document'] as $index => $doc)
            <div class="d-flex flex-column d-inline-flex align-items-center shadow-sm">
              <img src="{{ asset($doc->image_path) }}" alt="Image" class="c-doc-img" data-bs-toggle="modal" data-bs-target="#imgViewModal" onclick="onImageClicked({{$loop->index}})">
              <div class="d-flex justify-content-between w-100 bg-light-secondary mt-1 px-1 py-2">
                <span>{{ $documentType[$doc->document_type] }}</span>
                <div class="dropdown">
                    <span class="material-symbols-outlined" data-bs-toggle="dropdown">
                      more_vert
                    </span>
                  <ul class="dropdown-menu">
                    <form action="">
                      <li><button class="dropdown-item" type="button">Print</button></li>
                    </form>
                    <form action="{{ route('document.destroy', $doc->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <li><button class="dropdown-item" type="submit">Remove</button></li>
                    </form>
                  </ul>
                </div>
              </div>
            </div>
          @empty
            No DATA
          @endforelse
        </div>
      </div>
    </div>
  </div>
  {{-- Moadl Start - ImageViewer --}}
  <div class="modal fade" id="imgViewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-body">
          {{-- Caraousal Start --}}
          <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
              @foreach($student->user->document as $doc)
              <div id="carousel{{$loop->index}}" class="carousel-item {{ $loop->index == 0 ? 'active' : '' }}">
                <img src="{{ asset($doc->image_path) }}" class="d-block w-100 object-fit-contain" style="height: 400px; width: 800px;" alt="...">
              </div>
              @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
          {{-- Caraousal End --}}
        </div>
      </div>
    </div>
  </div>
  {{-- Moadl Start - ImageViewer --}}
</div>

<script>
  const item = document.querySelector("#carousel0");
  function  onImageClicked(index) {
    item.classList.remove("active");
    document.querySelector(`#carousel${index}`).classList.add("class", "active");
  }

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

