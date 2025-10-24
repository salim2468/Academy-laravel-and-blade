@extends("admin.layouts.master")
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
  <div class=" bg-color w-100 page-block position-relative">
    <div class="page-block_title">
      <span>@if(isset($notice->id)) 
        Update
        @else 
        Add 
        @endif Notice</span>
    </div>

    <div class="page-block_inner ">
      <div>
        @if(isset($notice))
        <form 
        action="{{ route('admin.notice.update',$notice->id) }}" 
        method="POST">
        @method('PUT')
        @else
        <form 
          action="{{ route('admin.notice.store')}}" 
          method="POST">
        @endif
          @csrf
          <div class="mb-3">
            <label for="formFile" class="form-label">Title</label>
            <input class="form-control c-input" type="text" name="title" value="{{isset($notice->title)? $notice->title : '' }}">
            @error('title')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="formFile" class="form-label">Description</label>
            <div id="editor" style="height:200px;">
              @if(isset($notice)) {!!$notice->description!!} @endif
            </div>
            <input type="hidden" id="editorContent" name="description" value="{{isset($notice->description) ? $notice->description : '' }}">
            @error('description')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="formFile" class="form-label">Attachment</label>
            <input class="form-control c-input" type="file" name="file" >
            @error('file')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn btn-primary mb-3 btn-main">@if(isset($notice))Update @else Upload @endif</button>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
  <script>
    var quill = new Quill('#editor', {
      theme: 'snow'
    });
    quill.on('text-change', function() {
          var editorContent = document.querySelector('#editorContent');
          editorContent.value = quill.root.innerHTML;
      });
  </script>
@endsection

