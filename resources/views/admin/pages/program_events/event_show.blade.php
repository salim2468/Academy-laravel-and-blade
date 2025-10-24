
@extends("admin.layouts.master")
@section('content')
<div class="page-block">
    <h5 class="page-block_title">{{$event->title}}</h5>
    <div class="page-block_inner">
        <div class="container d-flex flex-wrap justify-content-evenly">
                <div class="box text-center p-5">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2Nob29sfGVufDB8fDB8fHww"
                    alt=""
                    style="height:260px;width:500px;object-fit: cover;">
                </div>
                <p>{!!$event->description!!}</p>

        </div>
    </div>
</div>
@endsection
