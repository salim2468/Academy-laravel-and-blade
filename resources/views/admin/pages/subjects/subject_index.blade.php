
@extends("admin.pages.courses.course_main")
@section('course-content')
<div>
    <h5 class="page-block_title">Subject</h5>
    <div class="page-block_inner">
    <div class="accordion accordion-flush" id="accordionFlushExample" onclick="onAccordionClick()">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                <span class="material-symbols-outlined">
                    add_circle
                </span>
                Add New Subject
            </button>
          </h2>
          <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <form method="POST" action="{{ route('subject.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name">
                        @error('name')
                            <div>
                                <li class="error-text">
                                    {{$message}}
                                </li>
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                                    <div>
                                        <li class="error-text">
                                            {{$message}}
                                        </li>
                                    </div>
                                @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Class</label>
                        <select class="form-select" id="class" name="class">
                            <option value="">Select class</option>
                                <option value="11">11</option>
                                <option value="12">12</option>
                        </select>
                        @error('class')
                                    <div>
                                        <li class="error-text">
                                            {{$message}}
                                        </li>
                                    </div>
                                @enderror
                    </div>
                    <button type="button" id="clearBtn" class="btn btn-secondary" onclick="clearNewSubjectInput()">Clear</button>
                    <button type="submit" class="btn btn-primary btn-main">Add</button>
                </form>    
            </div>
          </div>
        </div>
    </div>
    @if ($errors->any())
        <div class="outter-error-text-container">
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="error-text">
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    @include('common.alert')
    <form class="d-flex flex-wrap justify-content-between pt-2" id="searchForm" action="{{route('subject.index')}}" method="GET">
        @csrf
        <select class="form-select form-select-sm mb-3 width-15 m-w-7r" id="countSelect"  aria-label="Small select example" name="count">
            <option value="50">Count</option>
            <option value="5" {{$count === '5' ? 'selected' : '' }}>Count 5</option>
            <option value="10" {{$count === '10' ? 'selected' : '' }}>Count 10</option>
            <option value="20" {{$count === '20' ? 'selected' : '' }}>Count 20</option>
            <option value="30" {{$count === '30' ? 'selected' : '' }}>Count 30</option>
            <option value="50" {{$count === '50' ? 'selected' : '' }}>Count 50</option>
        </select> 
        <div class="input-group mb-3 w-25 m-w-9r">
            <input type="text" class="form-control" name="keyword" value="{{$keyword}}" placeholder="Search..." aria-label="Recipient's username" aria-describedby="button-addon2">
            <button class="btn btn-outline-secondary d-flex" type="submit" id="button-addon2">
                <span class="material-symbols-outlined">
                search
                </span>
            </button>
        </div>
    </form>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col" class="width-5">#</th>
            <th scope="col" class="width-10">Subject</th>
            <th scope="col" class="border-end">Category</th>
            <th scope="col" colspan="2">Action</th>
          </tr>
        </thead>
        <tbody>
        @foreach($subjects as $subject)
            <tr>
                <td scope="row">{{ ($subjects->currentPage() - 1) * $subjects->perPage() + $loop->iteration }}</td>
                <td>{{$subject->name}}</td>
                <td class="border-end">
                    @forelse($subject->categories as $category)
          <span class="badge rounded-pill text-bg-secondary">{{ $category->name }}</span>
          @empty
          @endforelse
                </td>
                <td class="width-10">
                    <div id="editBtn" class="badge text-bg-success m-1"> Edit </div>
                    <div class="d-flex width-10">
                        <form action="{{route('subject.update',$subject->id)}}" method="POST">
                            @csrf
                            @method('PUT')    
                        <input type="text" name="name{{$subject->id}}" id="editInput" class="d-none">
                        @error('name'.$subject->id)
                            <div>
                                <li class="error-text">
                                    {{$message}}
                                </li>
                            </div>
                        @enderror
                        <button id="updateBtn" type="submit" class="badge text-bg-success m-1 d-none border-0"> Update </button>
                        <div id="cancelBtn" class="badge text-bg-secondary m-1 d-none"> Cancel </div>
                        </form>
                    </div>
                </td>
                <td class="width-10">
                    <div class="badge text-bg-danger m-1" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="onSubjectDelete({{$subject}})">Remove</div>
                </td>
            </tr>
        @endforeach  
    </tbody>
</table>
<div class="pagination-container">
    {{ $subjects->appends(['keyword' => $keyword, 'count' => $count])->links() }}
</div>
</div>
</div>
</div>
{{-- Delete Subject Modal Start --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
          <div class="modal-header">
             <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Subject ?</h1>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
             Are you sure you want to delete <span id="subjectNameModal" class="fw-bold"></span> Subject.
          </div>
          <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
             <form id="subjectDeleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-primary">Delete</button>
             </form>
          </div>
       </div>
    </div>
</div>
{{-- Delete Subject Modal End --}}
<script>

    const newCategoryInput = document.getElementById("name");
    function clearNewCategoryInput() {
        newCategoryInput.value = '';
    }

    document.querySelectorAll('#editBtn').forEach(function(editBtn) {
        editBtn.addEventListener('click', function() {
            var row = editBtn.closest('tr');
            row.querySelector('#cancelBtn').classList.remove('d-none');
            console.log(row);
            row.querySelector('#editInput').classList.remove('d-none');
            row.querySelector('#updateBtn').classList.remove('d-none');
            row.querySelector('#editBtn').classList.add('d-none');
        });
    });

    document.querySelectorAll('#cancelBtn').forEach(function(cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            var row = cancelBtn.closest('tr');
            row.querySelector('#cancelBtn').classList.add('d-none');
            console.log(row);
            row.querySelector('#editInput').classList.add('d-none');
            row.querySelector('#updateBtn').classList.add('d-none');
            row.querySelector('#editBtn').classList.remove('d-none');
        });
    });

    function onSubjectDelete(subject){
        console.log(subject);
        const subjectNameModal = document.querySelector('#subjectNameModal').innerText = subject['name'];

        const subjectDeleteForm = document.querySelector('#subjectDeleteForm');
        subjectDeleteForm.action =  `/subject/${subject['id']}`;
    }


    function clearNewSubjectInput() {
        document.getElementById('category_id').selectedIndex = 0;
        document.getElementById('name').value = '';
        document.getElementById('class').selectedIndex = 0;
    }

    function onAccordionClick(){
        document.querySelector('.outter-error-text-container')?.remove();
    }

    document.getElementById('countSelect').addEventListener('change', function() {
        document.getElementById('searchForm').submit();
    });
</script>
@endsection
