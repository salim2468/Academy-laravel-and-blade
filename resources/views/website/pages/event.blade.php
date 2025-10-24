@extends("website.layouts.master")
@section('content')
<style>
</style>
<div class="p-5 bg-color position-relative">
  <h4 class="text-center mt-1">Event</h4>
  @foreach($events as $event)
  <div class="d-flex flex-wrap direction-alt">
    <div class="box text-center p-5">
      <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2Nob29sfGVufDB8fDB8fHww"
       alt=""
       style="height:260px;width:576px;object-fit: cover;">
    </div>
    <div class="box p-5">
      <p class="text-xxl fw-bold m-0">{{$event->title}}</p>
      <span class="text-s fw-bold color-primary">{{$event->date}}</span>

      <div class="text-s h-126p overflow-hidden">
        {!!$event->description!!}
      </div>
      <div class="input-group mb-3 w-25 m-w-200p">
        <a class="input-group-text bg-main" href="{{route('website.event.show',$event->id)}}">
          See More
          <span class="material-symbols-outlined bg-main">
            arrow_forward
          </span>
        </a>
      </div>      
    </div>
  </div>
  @endforeach
  <div class="pagination-container">
    {{ $events->links()}}
  </div>
</div>
<div class="logo-container">
  <img src="{{asset('images/website/skrill.png')}}" alt="" class="logo">
  <img src="{{asset('images/website/asus.png')}}" alt="" class="logo">
  <img src="{{asset('images/website/intel.png')}}" alt="" class="logo">
  <img src="{{asset('images/website/discover.png')}}" alt="" class="logo">
</div>
@endsection