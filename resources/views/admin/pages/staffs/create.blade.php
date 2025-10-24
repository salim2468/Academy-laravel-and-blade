@extends("admin.layouts.master")
@section('content')
<div class="page-block">
  <h5 class="page-block_title">New Staff Registration</h5>
  <div class="page-block_inner">
    @include('common.alert')
    <form action="{{route('staff.store')}}" method="POST" id = "formId">
      @csrf
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="full_name" value="{{ old('full_name')}}">
        @error('full_name')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>

      <label for="gender" class="form-label">Gender</label>
      <br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male" {{old('gender') === 'male' ? 'checked' : ''}}/>
        <label class="form-check-label" for="inlineRadio1">Male</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female" {{old('gender') === 'female' ? 'checked' : ''}}/>
        <label class="form-check-label" for="inlineRadio2">Female</label>
      </div>
      @error('gender')
        <div class="error-text">{{ $message }}</div>
      @enderror
      <div class="row mt-2 mb-2">
        <div class="col">
          <label for="mobile_number" class="form-label">Mobile Number</label>
          <input type="number" class="form-control"  aria-label="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}">
          @error('mobile_number')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Dob</label>
          <input type="date" class="form-control" name="dob" value="{{ old('dob') }}">
          @error('dob')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input type="email" class="form-control" name="email" value="{{ old('email') }}">
        @error('email')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      
      <div class="row mt-2 mb-2">
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Temporary Address</label>
          <input type="text" class="form-control" id="temporary_address" name="temporary_address" value="{{ old('temporaryAddress') }}">
          @error('temporary_address')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Permanent Address</label>
          <input type="text" class="form-control" id="permanent_address"  name="permanent_address" value="{{ old('permanentAddress') }}">
          @error('permanent_address')
            <div class="error-text">{{ $message }}</div>
          @enderror
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input"  id= "addressCheck">
            <label class="form-check-label" for="addressCheck" >Same As Temporary Address</label>
          </div>
        </div>
      </div>
      <div class="col">
        <label for="qualification" class="form-label">Qualification</label>
        <input type="text" class="form-control" id="qualification"  name="qualification" value="{{ old('qualification') }}">
        @error('qualification')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="row mt-2 mb-2">
      <div class="col">
        <label for="salary" class="form-label">Salary</label>
        <input type="text" class="form-control" id="salary"  name="salary" value="{{ old('salary') }}">
        @error('salary')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="joined_date" class="form-label">Joined Date</label>
        <input type="date" class="form-control" id="joined_date"  name="joined_date" value="{{ old('joined_date') }}">
        @error('joined_date')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="years_of_experience" class="form-label">Years of Experiance</label>
        <input type="number" class="form-control" id="years_of_experience"  name="years_of_experience" value="{{ old('years_of_experience') }}">
        @error('years_of_experience')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      </div>
      <div class="row mt-2 mb-2">
        <div class="col">
          <label  class="form-label">Job Role</label>
          <select class="form-select mb-2" name="job_role" id="job_role" onchange="handleSubject()" value="{{ old('job_role') }}">
            <option value="">Select Job role</option>
            @foreach ($jobRoles as $value => $label)
              <option value="{{$value}}" {{ old('job_role') === $value ? 'selected' : ''}}>
                {{ $label }}
              </option>
            @endforeach
          </select>
          @error('job_role')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div> 
        <div class="col">
          <label  class="form-label">Subject</label>
          <select class="form-select mb-2" name="subject_id"  id="subject_id">
            <option value="0">None</option>
            @foreach ($subjects as $subject)
              <option value="{{ $subject->id }}" {{ old('subject_id', $subject->id ?? '') == $subject->name ? 'selected' : '' }}>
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
            <option value="{{ $value }}" {{ old('employment_type', $staff->employment_type ?? '') == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
          </select>
          @error('employment_type')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-main" onclick="submitForm()">Save</button>
    </form>
  </div>
</div>

<script>
  function handleSubject(){
    const selectedJobRole =document.getElementById('job_role').value;
    const subjectSelect =document.getElementById('subject_id');
    console.log(selectedJobRole);
    if(parseInt(selectedJobRole) !== 2){
      subjectSelect.value = "";
      subjectSelect.disabled = true;      
    } else {
      subjectSelect.disabled = false;      
    }
  }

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
