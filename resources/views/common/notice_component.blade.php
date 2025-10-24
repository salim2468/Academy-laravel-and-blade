<div class="dashboard-notice">
  <span class="color-main">Notice</span>
  @foreach ($notices as $notice)
  <div class="w-100 p-1 bg-white mb-2 rounded-2">
    <div class=" d-flex justify-content-between">
      <span class="text-s fw-bold">{{$notice->title}}</span>
      <span class="text-s">{{$notice->created_at}}</span>
    </div>
    <p class="overflow-hidden h-35p text-s">{{$notice->description}}</p>
  </div>
  @endforeach
  @if(Auth::user()->role == 'student')
  <a href="{{route('student.notice.index')}}" class="s-btn">See more</a>
  @else
  <a href="{{route('staff.notice.index')}}" class="s-btn">See more</a>
  @endif
</div>