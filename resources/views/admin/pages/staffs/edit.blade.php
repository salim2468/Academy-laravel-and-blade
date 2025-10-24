
@extends("admin.layouts.master")
@section('content')

<div class="page-block">
  <h4 class="page-block_title">Edit Staff Details</h4>
<div class="page-block_inner">
  @if(session('successMessage'))
  <div class="alert alert-success" role="alert">
    {{ session('successMessage') }}
  </div>
  @endif
  @if(session('errorMessage'))
  <div class="alert alert-danger" role="alert" >
    {{ session('errorMessage') }}
  </div>
  @endif
  <form action="{{route('staff.update', $staff->id) }}" method="POST">
    @method('PUT')
    @csrf
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" class="form-control"  name="fullName" value="{{$staff->full_name}}">
      @error('fullName')
        <div class="error-text">{{ $message }}</div>
      @enderror
    </div>
    <label for="exampleInputEmail1" class="form-label">Gender</label>
    <br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male" @if($staff->gender === 'male') checked @endif>
      <label class="form-check-label" for="inlineRadio1">Male</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female" @if($staff->gender === 'female') checked @endif>
      <label class="form-check-label" for="inlineRadio2">Female</label>
    </div>
    @error('gender')
    <div class="error-text">{{ $message }}</div>
    @enderror


    <div class="row mt-2 mb-2">
      <div class="col">
        <label for="mobile_number" class="form-label">Mobile Number</label>
        <input type="number" class="form-control"  aria-label="mobile_number" name="mobile_number" value="{{$staff->mobile_number}}">
        @error('mobile_number')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      {{-- <div class="col">
        <label for="exampleInputEmail1" class="form-label">Dob</label>
        <input type="date" class="form-control" name="dob" value="{{$staff->dob}}">
        @error('dob')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div> --}}
    </div>

    <div class="row mt-2 mb-2">
      <div class="col">
        <label for="temporary_address" class="form-label">Temporary Address</label>
        <input type="text" class="form-control" id="temporary_address" name="temporary_address" value="{{$staff->temporary_address}}">
        @error('temporary_address')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="permanent_address" class="form-label">Permanent Address</label>
        <input type="text" class="form-control" id="permanent_address"  name="permanent_address" value="{{$staff->permanent_address}}">
        @error('permanent_address')
          <div class="error-text">{{ $message }}</div>
        @enderror
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input"  id= "addressCheck">
          <label class="form-check-label" for="exampleCheck1" >Same As Temporary Address</label>
        </div>
      </div>
    </div>
    <div class="col">
      <label for="qualification" class="form-label">Qualification</label>
      <input type="text" class="form-control" id="qualification"  name="qualification" value="{{ $staff->qualification }}">
      @error('qualification')
        <div class="error-text">{{ $message }}</div>
      @enderror
    </div>
    <div class="row mt-2 mb-2">
      <div class="col">
        <label for="salary" class="form-label">Salary</label>
        <input type="text" class="form-control" id="salary"  name="salary" value="{{ $staff->salary }}">
        @error('salary')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="joined_date" class="form-label">Joined Date</label>
        <input type="date" class="form-control" id="joined_date"  name="joined_date" value="{{ $staff->joined_date ? $staff->joined_date->format('Y-m-d') : '' }}">
        @error('joined_date')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="years_of_experience" class="form-label">Years of Experiance</label>
        <input type="number" class="form-control" id="years_of_experience"  name="years_of_experience" value="{{ $staff->years_of_experience }}">
        @error('years_of_experience')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
    </div>
    <div class="row mt-2 mb-2">
      <div class="col">
        <label  class="form-label">Subject</label>
        <select class="form-select mb-2" name="subject_id"  id="subject_id">
          @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" {{ $staff->subject_id == $subject->id ? 'selected' : '' }}>
              {{ $subject->name }}
            </option>
          @endforeach
        </select>
        @error('subject_id')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label  class="form-label">Employment Type</label>
        <select class="form-select mb-2" name="employment_type"  id="employment_type">
          @foreach ($employeeTypes as $value => $label)
          <option value="{{ $value }}" {{ $staff->employment_type == $value ? 'selected' : '' }}>
              {{ $label }}
          </option>
      @endforeach
        </select>
        @error('employment_type')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      
      <div class="col">
        <label  class="form-label">Job Role</label>
        <select class="form-select mb-2" name="job_role" id="job_role" value="{{ $staff->job_role }}">
          <option value="">Select Job role</option>
          @foreach ($jobRoles as $value => $label)
            <option value="{{$value}}" {{ $staff->job_role === $value ? 'selected' : ''}}>
              {{ $label }}
            </option>
          @endforeach
        </select>
        @error('job_role')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div> 
    </div>
    <button type="submit" class="btn btn-primary btn-main" >Update</button>
  </form>
</div>
</div>

<script>
   var codeText = document.getElementById('code');

  // address auto copy if same address
  var checkbox = document.getElementById('addressCheck');
  checkbox.addEventListener('change', handleCheckboxChange);

  function handleCheckboxChange(){
    var temporaryAddress = document.getElementById('temporary_address');
    var permanentAddress = document.getElementById('permanent_address');
    if (checkbox.checked) {
      permanentAddress.value = temporaryAddress.value;
    } else {
      permanentAddress.value = "";
    }
  }
</script>
@endsection
