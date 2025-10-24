
@extends("admin.layouts.master")
@section('content')
<div class="page-block">
  <h5 class="page-block_title">New Student Registration</h5>
  <div class="page-block_inner">
    @include('common.alert')
    <form action="{{route('student.store')}}" method="POST" id = "formId">
      @csrf
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="fullName" value="{{ old('fullName')}}">
        @error('fullName')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>

      <label for="exampleInputEmail1" class="form-label">Gender</label>
      <br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male" {{old('gender') === 'Male' ? 'checked' : ''}}/>
        <label class="form-check-label" for="inlineRadio1">Male</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female" {{old('gender') === 'Female' ? 'checked' : ''}}/>
        <label class="form-check-label" for="inlineRadio2">Female</label>
      </div>
      @error('gender')
        <div class="error-text">{{ $message }}</div>
      @enderror
      <div class="row mt-2 mb-2">
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Mobile Number</label>
          <input type="number" class="form-control"  aria-label="First name" name="mobileNumber" value="{{ old('mobileNumber') }}">
          @error('mobileNumber')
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
          <input type="text" class="form-control" id="temporaryAddress" name="temporaryAddress" value="{{ old('temporaryAddress') }}">
          @error('temporaryAddress')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <label for="exampleInputEmail1" class="form-label">Permanent Address</label>
          <input type="text" class="form-control" id="permanentAddress"  name="permanentAddress" value="{{ old('permanentAddress') }}">
          @error('permanentAddress')
            <div class="error-text">{{ $message }}</div>
          @enderror
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input"  id= "addressCheck">
            <label class="form-check-label" for="addressCheck" >Same As Temporary Address</label>
          </div>
        </div>
      </div>
  
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Parents Full Name</label>
        <input type="text" class="form-control"  name="parentName" value="{{ old('parentName') }}">
        @error('parentName')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label  class="form-label">Parents Mobile Number</label>
        <input type="number" class="form-control"  name="parentMobileNumber" value="{{ old('parentMobileNumber') }}">
        @error('parentMobileNumber')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="row mt-2 mb-2">
        <div class="col">
          <label  class="form-label">Select Grade</label>
          <select class="form-select mb-2" name="grade"  id="grade">
            <option value=11 {{ old('grade') === '11' ? 'selected' : ''}}>11</option>
            <option value=12 {{ old('grade') === '12' ? 'selected' : ''}}>12</option>
          </select>
          @error('grade')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <label  class="form-label">Program</label>
          <select class="form-select mb-2" name="program" id="program" onchange="handleCodeChange()" value="{{ old('program') }}">
            <option value="">Select Program</option>
            
            <option value="Science" {{ old('program') === 'Science' ? 'selected' : ''}}>
              Science
            </option>
            <option value="Management" {{ old('program') === 'Management' ? 'selected' : ''}}>
              Management
            </option>
            <option value="Humanities" {{ old('program') === 'Humanities' ? 'selected' : ''}}>
              Humanities
            </option>
          </select>
          @error('program')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div> 
      </div>

      <div class="row mt-2 mb-2">
        <div class="col">
          <label  class="form-label">Faculty</label>          
          <select class="form-select mb-2" name="faculty" id="faculty" onchange="handleCodeChange()">
            <option value="">Select Faculty</option>
            <option value="Physics" {{ old('faculty') === 'Physics' ? 'selected' : ''}}>
              Physics
            </option>
            <option value="Biology" {{ old('faculty') === 'Biology' ? 'selected' : ''}}>
              Biology
            </option>
            <option value="Management" {{ old('faculty') === 'Management' ? 'selected' : ''}}>
              Management
            </option>
          </select>
          @error('faculty')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <label  class="form-label">Shift</label>
          <select class="form-select mb-2" name="shift"  id="shift" onchange="handleCodeChange()">
            <option value="Morning" {{ old('shift') === 'Morning' ? 'selected' : '' }}>
              Morning
            </option>
            <option value="Day" {{ old('shift') === 'Day' ? 'selected' : '' }}>
              Day
            </option>
          </select>
          @error('shift')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="row mt-2 mb-2">
        <div class="col">
          <label  class="form-label">Category</label>
          <select class="form-select mb-2" name="category_id" id="category_id">
            <option value="">Select Category</option>
            @foreach($categories as $category)
            <option value="{{$category->id}}" {{ old('category_id') === (string)$category->id ? 'selected' : ''}}>
              {{$category->name}}
            </option>
            @endforeach
          </select>
          @error('category')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
        <div class="col">
          <div class="mb-3">
            <label  class="form-label" >Code</label>
            <input type="text" class="form-control" name="code"  id="code" value="SPM" readonly value="{{ old('code') }}">
            @error('code')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="col">
          <div class="mb-3">
            <label  class="form-label" >Batch</label>
            <input type="number" class="form-control" name="batch"  id="code" value="2024" value="{{ old('code') }}">
            @error('code')
              <div class="error-text">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-main" onclick="submitForm()">Save</button>
    </form>
  </div>
</div>

<script>
  var codeText = document.getElementById('code');

  function handleCodeChange(){
    const selectedFaculty =document.getElementById('faculty').value;
    const selectedShift =document.getElementById('shift').value;
    if(selectedFaculty === 'Physics' && selectedShift === 'Morning'){
      codeText.value = 'SPM';
    }else if(selectedFaculty === 'Physics'  && selectedShift === 'Day'){
      codeText.value = 'SPD';
    }else if(selectedFaculty === 'Biology'  && selectedShift === 'Morning'){
      codeText.value = 'SBM';
    }else if(selectedFaculty === 'Biology'  && selectedShift === 'Day'){
      codeText.value = 'SBD';
    }
    else if(selectedFaculty === 'Management'  && selectedShift === 'Morning'){
      codeText.value = 'MM';
    }else if(selectedFaculty === 'Management'  && selectedShift === 'Day'){
      codeText.value = 'MD';
    }
  }

  // address auto copy if same address
  var checkbox = document.getElementById('addressCheck');
  checkbox.addEventListener('change', handleCheckboxChange);

  function handleCheckboxChange(){
    var temporaryAddress = document.getElementById('temporaryAddress');
    var permanentAddress = document.getElementById('permanentAddress');
    if (checkbox.checked) {
      permanentAddress.value = temporaryAddress.value;
    } else {
      permanentAddress.value = "";
    }
  }

function submitForm(e){
  e.preventDefault();
  const fullName = document.getElementById('fullName').value.trim();
  console.log(fullName);
  if(fullName=== '' || fullName === null) {
    alert('Empty');
    return ;
  } else {
    const formId = document.getElementById('formId');
    form.submit();
  }
}

</script>
@endsection
