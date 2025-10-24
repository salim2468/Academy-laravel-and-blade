
@extends("admin.layouts.master")

@section('content')
<style>
  .img-num-card:hover{
    background: #ccdceb;
  }
  .fixed-width-sm{
    width: 150px;
  }
  .fixed-width-m{
    width: 300px;
  }

</style>
<div class="page-block">
  <h5 class="page-block_title">All Students</h5>
    <div class="page-block_inner">
      <div class="card-container">
        <a href="{{route('student.studentByClassAndFaculty',['class'=>11,'faculty'=>'physics'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 11</span>
              <span class="value">Physics</span>
            </div>
          </div>
        </a>  
        <a href="{{route('student.studentByClassAndFaculty',['class'=>11,'faculty'=>'biology'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 11</span>
              <span class="value">Biology</span>
            </div>
          </div>
        </a>  
        <a href="{{route('student.studentByClassAndFaculty',['class'=>11,'faculty'=>'management'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 11</span>
              <span class="value">Management</span>
            </div>
          </div>
        </a>  
        <a href="{{route('student.studentByClassAndFaculty',['class'=>12,'faculty'=>'physics'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 12</span>
              <span class="value">Physics</span>
            </div>
          </div>
        </a>  
        <a href="{{route('student.studentByClassAndFaculty',['class'=>12,'faculty'=>'biology'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 12</span>
              <span class="value">Biology</span>
            </div>
          </div>
        </a>  
        <a href="{{route('student.studentByClassAndFaculty',['class'=>12,'faculty'=>'management'])}}" class="text-decoration-none">
          <div class="img-num-card">
            <img src="{{ asset('images/graduated.png') }}" alt="">
            <div class="d-flex flex-column ms-3">
              <span class="title">Class 12</span>
              <span class="value">Management</span>
            </div>
          </div>
        </a>
      </div>    
      <div class="container px-2 py-2 my-4 search-bar-bg">
        {{-- <h5 class="me-2 ps-2  title-left-border ">All Students</h5> --}}
        <form action="{{ route('student.index') }}" method="GET" class="d-flex flex-wrap flex-fill justify-content-evenly me-2" >
            <div class="input-group fixed-width-m flex-fill m-1">
              <span class="input-group-text" id="basic-addon2">Batch</span>
              <select class="form-select form-select-sm fixed-width-sm" name="batch">
                <option value="{{date('Y')}}" selected>{{date('Y')}}</option>
                <option value="2023" @if($oldBatchValue == '2023') selected @endif>2023</option>
                <option value="2022" @if($oldBatchValue == '2022') selected @endif>2022</option>
              </select>
            </div>
            <div class="input-group fixed-width-m flex-fill m-1">
              <span class="input-group-text" id="basic-addon2">Grade</span>
              <select class="form-select form-select-sm fixed-width-sm" name="grade">
                <option value="" selected>None</option>
                <option value="11" @if($oldGradeValue == '11') selected @endif>Grade 11</option>
                <option value="12" @if($oldGradeValue == '12') selected @endif>Grade 12</option>
              </select>
            </div>
            <div class="input-group fixed-width-m flex-fill m-1">
              <span class="input-group-text" id="basic-addon2">Faculty</span>
              <select class="form-select form-select-sm fixed-width-sm" name="faculty">
                <option value="" selected>None</option>
                <option value="Physics" {{$oldFacultyValue === 'Physics' ? 'selected' : '' }}>Physics</option>
                <option value="Biology" {{$oldFacultyValue === 'Biology' ? 'selected' : '' }}>Biology</option>
              </select>
            </div>
            <div class="input-group fixed-width-m flex-fill m-1">
              {{old('category_id')}}
              <span class="input-group-text">Category</span>
              <select class="form-select form-select-sm fixed-width-sm" name="category_id">
                <option value="" selected>None</option>
                @foreach($categories as $category)
                <option value="{{$category->id}}" {{$category->id == $oldCategoryValue ? 'selected' : '' }}>{{$category->name}}</option>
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
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endif
      <div class="table-responsive">

      <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col" class="width-3">#</th>
            <th scope="col" class="width-40">Name</th>
            <th scope="col" class="width-5">Batch</th>
            <th scope="col" class="width-10">Program</th>
            <th scope="col" class="width-5">Grade</th>
            <th scope="col" class="width-8">Faculty</th>
            <th scope="col" class="width-8">Shift</th>
            <th scope="col" class="width-15">Category</th>
            <th scope="col" class="width-5"></th>
          </tr>
        </thead>
        <tbody>
        @forelse ($studentList as $student)
          <tr>
            <td scope="row">{{$loop->iteration + ($studentList->perPage() * ($studentList->currentPage()-1))}}</td>
            <td>{{$student->fullName}}</td>
            <td>{{$student->batch}}</td>
            <td>Management(static)</td>
            <td>{{$student->grade}}</td>
            <td>{{$student->faculty}}</td>
            <td>{{$student->shift}}</td>
            <td>{{$student->category->name}}</td>
            <td>
              <a href="{{route('student.show',['student'=>$student->id])}}" class="view-btn">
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
        {{ $studentList->appends(['keyword' => $searchText, 'grade' => $oldGradeValue, 'faculty' => $oldFacultyValue])->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
