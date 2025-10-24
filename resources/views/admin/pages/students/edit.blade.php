
@extends("admin.layouts.master")
@section('content')

<div class="page-block">
  <h4 class="page-block_title">Edit Student Details</h4>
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
  <form action="{{route('student.update', $student->id) }}" method="POST">
    @method('PUT')
    @csrf
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" class="form-control"  name="fullName" value="{{$student->fullName}}">
      @error('fullName')
        <div class="error-text">{{ $message }}</div>
      @enderror
    </div>
    <label for="exampleInputEmail1" class="form-label">Gender</label>
    <br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male" @if($student->gender === 'Male') checked @endif>
      <label class="form-check-label" for="inlineRadio1">Male</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female" @if($student->gender === 'Female') checked @endif>
      <label class="form-check-label" for="inlineRadio2">Female</label>
    </div>
    @error('gender')
    <div class="error-text">{{ $message }}</div>
    @enderror


    <div class="row mt-2 mb-2">
      <div class="col">
        <label for="exampleInputEmail1" class="form-label">Mobile Number</label>
        <input type="number" class="form-control"  aria-label="First name" name="mobileNumber" value="{{$student->mobileNumber}}">
        @error('mobileNumber')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="exampleInputEmail1" class="form-label">Dob</label>
        <input type="date" class="form-control" name="dob" value="{{$student->dob}}">
        @error('dob')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="row mt-2 mb-2">
      <div class="col">
        <label for="exampleInputEmail1" class="form-label">Temporary Address</label>
        <input type="text" class="form-control" id="temporaryAddress" name="temporaryAddress" value="{{$student->temporaryAddress}}"">
        @error('temporaryAddress')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label for="exampleInputEmail1" class="form-label">Permanent Address</label>
        <input type="text" class="form-control" id="permanentAddress"  name="permanentAddress" value="{{$student->permanentAddress}}">
        @error('permanentAddress')
          <div class="error-text">{{ $message }}</div>
        @enderror
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input"  id= "addressCheck">
          <label class="form-check-label" for="exampleCheck1" >Same As Temporary Address</label>
        </div>
      </div>
    </div>
      
    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label">Parents Full Name</label>
      <input type="text" class="form-control"  name="parentName" value="{{$student->parentName}}">
      @error('parentName')
        <div class="error-text">{{ $message }}</div>
      @enderror
    </div>
    <div class="mb-3">
      <label  class="form-label">Parents Mobile Number</label>
      <input type="number" class="form-control"  name="parentMobileNumber" value="{{$student->parentMobileNumber}}">
      @error('parentMobileNumber')
        <div class="error-text">{{ $message }}</div>
      @enderror
    </div>

    <div class="row mt-2 mb-2">
      <div class="col">
        <label  class="form-label">Select Grade</label>
        <select class="form-select mb-2" name="grade"  id="grade" value="{{$student->grade}}"> 
          <option value=11>11</option>
          <option value=12>12</option>
        </select>
        @error('grade')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label  class="form-label">Program</label>
        <select class="form-select mb-2" name="program" id="program" onchange="handleCodeChange()" value="">
          <option value="Science">Science</option>
          <option value="Management">Management</option>
          <option value="Humanities">Humanities</option>
        </select>
        @error('program')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="row mt-2 mb-2">
      <div class="col">
        <label  class="form-label">Select Faculty</label>
        <select class="form-select mb-2" name="faculty" id="faculty" onchange="handleCodeChange()" value="{{$student->faculty}}">
          <option value="Physics">Physics</option>
          <option value="Biology">Biology</option>
          <option value="Management">Management</option>
        </select>
        @error('faculty')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <label  class="form-label">Select Shift</label>
        <select class="form-select mb-2" name="shift"  id="shift" onchange="handleCodeChange()" value="{{$student->shift}}">
          <option value="Morning">Morning</option>
          <option value="Day">Day</option>
        </select>
        @error('shift')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      
    </div>

    <div class="row mt-2 mb-2">
      <div class="col">
        <label  class="form-label">Category</label>
        <select class="form-select mb-2" name="category_id" id="category">
          @foreach($categories ?? [] as $category)
            <option value="{{$category->id}}" {{$category->id === $student->category->id ? 'selected' : ''}}>{{$category->name}}</option>
          @endforeach
        </select>
        @error('category')
          <div class="error-text">{{ $message }}</div>
        @enderror
      </div>
      <div class="col">
        <div class="mb-3">
          <label  class="form-label" >Code</label>
          <input type="text" class="form-control" name="code"  id="code" value="{{$student->code}}" readonly>
          @error('code')
            <div class="error-text">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary btn-main" >Update</button>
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



</script>
@endsection
