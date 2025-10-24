@extends("website.layouts.master")
@section('content')
<style>
</style>
<div class="pt-5 bg-color">
    <h4 class="text-center mt-1">Course we offer</h4>
    <div class="highlights-card-container">
      @foreach($categories as $category)
        <span class="circle circle-top-position">
        </span>
        <div class="highlights-card">
          <span class="material-symbols-outlined">
            memory
            </span>
          <span class="card-title">{{$category->name}}</span>
          <p class="color-dim text-s">Equipped with the latest hardware and software for projects.</p>
        </div>
      @endforeach
      <span class="circle circle-bottom-position">
      </span>
    </div>
</div>
@endsection