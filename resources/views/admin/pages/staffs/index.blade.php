
@extends("admin.layouts.master")

@section('content')
<style>
  .fixed-width-sm{
    width: 150px;
  }
  .fixed-width-m{
    width: 300px;
  }
</style>
<div class="page-block">
  <h5 class="page-block_title">All Staff</h5>
    <div class="page-block_inner">
      <div class="container px-2 py-2 my-4 search-bar-bg">
        <form action="{{ route('staff.index') }}" method="GET" class="d-flex flex-wrap flex-fill justify-content-evenly me-2" >
            <div class="input-group fixed-width-m flex-fill m-1">
              <span class="input-group-text" id="basic-addon2">Subject</span>
              <select class="form-select form-select-sm fixed-width-sm" name="subject">
                <option value="" selected>None</option>
                @foreach($subjects as $subject)
                  <option value="{{ $subject->id }}" {{ $oldSubjectValue == $subject->id ? 'selected' : '' }}>
                    {{ $subject->id }}{{ $subject->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="input-group fixed-width-m flex-fill m-1">
              <span class="input-group-text" id="basic-addon2">Job roles</span>
              <select class="form-select form-select-sm fixed-width-sm" name="job_role">
                <option value="" selected>None</option>
                @foreach($jobRoles as $value => $jobRoleLabel)
                  <option value="{{ $value }}" {{ $oldJobRolesValue == $value ? 'selected' : '' }}>
                    {{ $jobRoleLabel }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="input-group fixed-width-m flex-fill m-1">
              <input type="text" class="form-control" value="{{ $searchText }}" name="keyword">
              <button class="input-group-text"  type="submit" >Search</button>
            </div>
          </form>
      </div>
      @if(session('successMessage'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('successMessage') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
          </button>
        </div>
      @endif
      
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th scope="col" class="width-3">#</th>
              <th scope="col" class="width-40">Name</th>
              <th scope="col" class="width-10">Subject</th>
              <th scope="col" class="width-10">Conatct</th>
              <th scope="col" class="width-8">Job Role</th>
              <th scope="col" class="width-10">Joined Date</th>
              <th scope="col" class="width-8">Qualification</th>
              <th scope="col" class="width-5">Experiance(Yrs)</th>
              <th scope="col" class="width-5"></th>
            </tr>
          </thead>
          <tbody>
          @forelse ($staffs as $staff)
            <tr>
              <td scope="row">{{$loop->iteration + ($staffs->perPage() * ($staffs->currentPage()-1))}}</td>
              <td>{{ $staff->full_name }}</td>
              <td>{{ $staff->subject->name ?? '' }}</td>
              <td>{{ $staff->mobile_number ?? '' }}</td>
              <td>{{ $staff->job_role_name }}</td>
              <td>{{ $staff->joined_date ? $staff->joined_date->format('Y-m-d') : '' }}</td>
              <td>{{ $staff->qualification }}</td>
              <td>{{ $staff->years_of_experience }}</td>
              <td>
                <a href="{{route('staff.show',['staff'=>$staff->id])}}" class="view-btn">
                  View
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center">No Data</td>
            </tr>
            @endforelse 
          </tbody>
        </table>
      </div>
      <div class="pagination-container">
        {{ $staffs->appends(['keyword' => $searchText, 'subject' => $oldSubjectValue, 'job_role' => $oldJobRolesValue])->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
