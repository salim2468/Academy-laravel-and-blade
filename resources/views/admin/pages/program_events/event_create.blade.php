@extends("admin.layouts.master")

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<div class="container">
<div class="page-block">
    <div class="page-block_title">
        <span>@if(isset($event->id)) 
        Update
        @else 
        Add 
         @endif Event</span>
    </div>
    <div class="page-block_inner">
        @include('common.alert')
        <div>
            @if(isset($event))
            <form 
            action="{{ route('admin.event.update',$event->id) }}" 
            method="POST">
            @method('PUT')
            @else
            <form 
              action="{{ route('admin.event.store')}}" 
              method="POST">
            @endif
              @csrf
              <div class="mb-3">
                <label for="formFile" class="form-label">Title</label>
                <input class="form-control c-input" type="text" name="title" value="{{isset($event->title)? $event->title : '' }}">
                @error('title')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
      
              <div class="mb-3">
                <label for="formFile" class="form-label">Description</label>
                <div id="editor" style="height:200px;">
                  @if(isset($event)) {!!$event->description!!} @endif
                </div>
                <input type="hidden" id="editorContent" name="description" value="{{isset($event->description) ? $event->description : '' }}">
                @error('description')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="formFile" class="form-label">Program At</label>
                <input class="form-control c-input" type="date" name="date" value="{{isset($event->date) ? $event->date : '' }}">
                @error('date')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
      
              <div class="mb-3">
                <label for="formFile" class="form-label">Attachment</label>
                <input class="form-control c-input" type="file" name="image_path" >
                @error('image_path')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              </div>
              <button type="submit" class="btn btn-primary mb-3 btn-main">@if(isset($event))Update @else Upload @endif</button>
          </div>
    </div>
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
