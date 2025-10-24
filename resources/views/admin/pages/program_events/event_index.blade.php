
@extends("admin.layouts.master")
@section('content')
<div class="page-block">
    <h5 class="page-block_title">Events</h5>
    <div class="page-block_inner">
        <div class="container d-flex flex-wrap justify-content-evenly">
            @foreach($events as $event)
            <div class="d-flex flex-wrap direction-alt">
                <div class="box text-center p-5">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2Nob29sfGVufDB8fDB8fHww"
                    alt=""
                    style="height:260px;width:500px;object-fit: cover;">
                </div>
                <div class="box p-5">
                    <p class="text-xxl fw-bold m-0">{{$event->title}}</p>
                    <span class="text-s fw-bold color-primary">{{$event->date}}</span>
                    <div class="text-s h-126p overflow-hidden">
                        {!!$event->description!!}
                    </div>
                    <div class="input-group mb-3 w-25 m-w-200p">
                        <a class="input-group-text" href="{{route('admin.event.show',$event->id)}}">
                        See More
                        <span class="material-symbols-outlined color-light">
                            arrow_forward
                        </span>
                        </a>
                    </div>      
                </div>
            </div>
        @endforeach
        </div>
        {{-- <div class="d-flex justify-content-center mt-5">
            <div class="btn-container">
                <a class="view-btn">View More</a>
            </div>
        </div> --}}
        <div class="pagination-container">
            {{ $events->links()}}
        </div>
    </div>
</div>
<script>
    // $(document).ready(function(){
    //     $('.view-btn').click(function(){
    //         console.log('click');
    //     })
    // });
    // getEventData()
</script>
@endsection
