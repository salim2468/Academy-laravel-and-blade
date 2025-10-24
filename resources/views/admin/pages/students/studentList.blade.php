
@extends("admin.layouts.master")

@section('content')

<div class="page-block">
  <h5 class="page-block_title">Class {{$grade}} -  {{strtoUpper($faculty)}}</h5>
  <div class="page-block_inner">
    <div class="container px-2 py-2 my-4 search-bar-bg">
      <form action="{{ route('student.studentByClassAndFaculty',['class'=>$grade,'faculty'=>$faculty]) }}" method="GET" class="d-flex flex-wrap flex-fill justify-content-evenly  me-2" >
        <div class="input-group fixed-width-m flex-fill m-1">
          <input type="text" class="form-control"  value="{{ $searchText }}"  name="keyword">
          <button class="input-group-text"  type="submit" >Search</button>
        </div>
      </form>
    </div>
    <table class="table table-hover">
      <thead>
        <tr>
        <th scope="col" class="width-3">#</th>
        <th scope="col" class="width-40">Name</th>
        <th scope="col" class="width-5">Email</th>
        <th scope="col" class="width-5">Shift</th>
        <th scope="col" class="width-5"></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($studentList as $index=>$student)
          <tr>
            <td scope="row">{{$loop->iteration + ($studentList->perPage() * ($studentList->currentPage()-1))}}</td>
            <td>{{$student->fullName}}</td>
            <td>{{$student->user->email}}</td>
            <td>{{$student->shift}}</td>
            <td style="width: 100px">
              <a
                class="view-btn" 
                href="{{route('student.show',['student'=>$student->id])}}">
                View
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center">No Data</td>
          </tr>
        @endforelse 
      </tbody>
    </table>
    <div class="pagination-container">
      {{ $studentList->links() }}
    </div>
  </div>
</div>
@endsection
