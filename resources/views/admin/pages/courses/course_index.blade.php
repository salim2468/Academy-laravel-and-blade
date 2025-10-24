
@extends("admin.pages.courses.course_main")
@section('course-content')
<style>
</style>

<div>
    <h5 class="page-block_title">Courses</h5>
    <div class="page-block_inner">
        {{-- card container start --}}
        <div class="row">
            @foreach ($categories as $category)
            {{-- card item start --}}
            <div class="col-12 col-sm-6 col-md-4 p-1">
                <div class="card border" 
                    style="min-height:250px; box-shadow: rgba(17, 17, 26, 0.05) 0px 1px 0px, rgba(17, 17, 26, 0.1) 0px 0px 8px;">
                    <div class="card-header fw-bold c-logo" style="background: white;">
                    {{ $category->name }}
                    </div>
                    <div class="card-body row">
                        @forelse($category->subjects as $subject)
                            <ul class="col-6 text-center list-group">
                                <li class="text-m list-group-item">{{$subject->name}}</li>
                            </ul>
                            @empty
                            <span class="text-m d-flex align-items-center justify-content-center mt-5">
                                <span class="material-symbols-outlined alert-icon">
                                    exclamation
                                </span>
                                <span>
                                    No Subject Registerd
                                </span>
                            </span>
                            @endforelse
                    </div>
                </div>
            </div>
            {{-- card item end --}}
            @endforeach
        </div>
        {{-- card container end --}}
    </div>
</div>
@endsection
