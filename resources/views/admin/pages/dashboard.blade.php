@extends("admin.layouts.master")
@section('content')

<div class="page-block">
  <h5 class="page-block_title">Dashboard</h5>
  <div class="page-block_inner">
    <div class="card-container justify-content-center justify-content-xl-start">
      <div class="img-num-card">
        <div class="d-flex flex-column">
          <span class="title">Student</span>
          <span class="value">{{ $count['studentCount'] }}</span>
        </div>
        <img src="{{ asset('images/graduated.png') }}" alt="">
      </div>
      @foreach($count['staffCounts'] as $staffCount)
        <div class="img-num-card">
          <div class="d-flex flex-column">
            <span class="title">{{ $staffCount->job_role_name }}</span>
            <span class="value">{{ $staffCount['count'] }}</span>
          </div>
          <img src="{{ asset($imgUrl[$staffCount['job_role']]) }}" alt="{{ $staffCount->job_role_name }}">
        </div>
      @endforeach
    </div>
    @include('common.graph')  
    <div class="dashboard-user-section">
      <h6>Student</h6>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th scope="col" class="width-3">#</th>
              <th scope="col" class="width-80">Name</th>
              <th scope="col" class="width-20">Grade</th>
              <th scope="col" class="width-20">Faculty</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($students as $student)
            <tr>
              <td scope="row" >{{ $loop->iteration }}</td>
              <td >{{ $student->fullName }}</td>
              <td >{{ $student->grade }}</td>
              <td >{{ $student->faculty ?? 'N/A' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="btn-container">
        <a class="view-btn" 
          href={{ route('student.index') }}>See All</a>
      </div>
    </div>
    {{--  --}}
    <div class="dashboard-user-section">
      <h6>Staff</h6>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th scope="col" class="width-3">#</th>
              <th scope="col" class="width-80">Name</th>
              <th scope="col" class="width-20">Subject</th>
              <th scope="col" class="width-20">Job Role</th>
            </tr>
          </thead>
          <tbody>  
            @forelse ($staffs as $staff)
            <tr>
              <td scope="row">{{ $loop->iteration + ($staffs->perPage() * ($staffs->currentPage()-1)) }}</td>
              <td>{{ $staff->full_name }}</td>
              <td>{{ $staff->subject->name ?? 'N/A' }}</td>
              <td>{{ $staff->job_role_name }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center">No Data</td>
            </tr>
            @endforelse 
          </tbody>
        </table>
      </div>
      <div class="btn-container">
        <a class="view-btn" href="{{ route('staff.index') }}">
          See All
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
