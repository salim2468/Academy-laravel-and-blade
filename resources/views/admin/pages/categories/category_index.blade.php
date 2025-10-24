
@extends("admin.pages.courses.course_main")

@section('course-content')

<style>
     .sort-icon {
        margin-left: 0.2rem
     }
    .sort-icon:hover {
        cursor: pointer;
        background: gainsboro;
        border-radius: 50%;
    }
</style>

<div>
    <h5 class="page-block_title">Category</h5>
    <div class="page-block_inner">
        <div class="accordion accordion-flush" id="accordionFlushExample" onclick="onAccordionClick()">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                        <span class="material-symbols-outlined">
                            add_circle
                        </span>
                        Add New Category
                    </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <form method="POST" action="{{ route('category.store') }}">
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
                            <button type="button" id="clearBtn" class="btn btn-secondary" onclick="clearNewCategoryInput()">Clear</button>
                            <button type="submit" class="btn btn-primary btn-main">Save changes</button>
                        </form>    
                    </div>
                </div>
            </div>
        </div>
        @error('name')
            <div class="outter-error-text-container">
                <li class="error-text">
                    {{$message}}
                </li>
            </div>
        @enderror
        @include('common.alert')
        <form class="d-flex flex-wrap justify-content-between pt-2" id="searchForm" action="{{route('category.index')}}" method="GET">
            @csrf
            <select class="form-select form-select-sm mb-3 width-15 m-w-7r" id="countSelect"  aria-label="Small select example" name="count">
                <option value="50" {{$count === '50' ? 'selected' : '' }}>Count</option>
                <option value="5" {{$count === '5' ? 'selected' : '' }}>Count 5</option>
                <option value="10" {{$count === '10' ? 'selected' : '' }}>Count 10</option>
                <option value="20" {{$count === '20' ? 'selected' : '' }}>Count 20</option>
                <option value="30" {{$count === '30' ? 'selected' : '' }}>Count 30</option>
                {{-- <option value="50" {{$count === '50' ? 'selected' : '' }}>Count 50</option> --}}
            </select> 
            <div class="input-group mb-3 w-25 m-w-9r">
                <input type="text" class="form-control" name="keyword" value="{{$keyword}}" placeholder="Search..." aria-label="Recipient's username" aria-describedby="button-addon2">
                <button class="btn btn-outline-secondary d-flex" type="submit" id="button-addon2">
                    <span class="material-symbols-outlined">
                    search
                    </span>
                </button>
            </div>
            <input type="text" id="orderId" hidden value="{{$order}}" name="order">
            <input type="text" id="" hidden value="name" name="sort">
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col" >
                       <span class="d-flex">
                           Category
                           @if ($order == 'ASC') 
                           <span class="material-symbols-outlined sort-icon" onclick="sortingClicked('DESC')">
                            arrow_drop_up
                        </span>
                        @else    
                        <span class="material-symbols-outlined sort-icon" onclick="sortingClicked('ASC')">
                            arrow_drop_down
                        </span>
                        @endif
                    </span>
                    </th>
                    <th scope="col" colspan="2">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td scope="row" class="width-5">{{($categories->currentPage()-1) * $categories->perPage() + $loop->iteration}}</td>
                        <td class="border-end w-50">{{$category->name}}</td>
                        <td class="width-10">
                            {{-- <button onclick="onAddSubjectClicked({{$category}})" id="hiddenBtn" type="button" class="btn btn-secondary p-1" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                                Add
                            </button> --}}
                            <div class="badge text-bg-secondary m-1" data-bs-toggle="modal" data-bs-target="#addSubjectModal" onclick="onAddSubjectClicked({{$category}})"> Add </div>
                            <div style="" id="editBtn" class="badge text-bg-success m-1"> Edit </div>
                            <div class="d-flex">
                                <form action="{{route('category.update',$category->id)}}" method="POST">
                                    @csrf
                                    @method('PUT')    
                                <input type="text" name="name{{$category->id}}" id="editInput" class="d-none">
                                @error('name'.$category->id)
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
                        <td class="width-5">
                            <div class="badge text-bg-danger m-1" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="onCategoryDelete({{$category}})">Remove </div>
                        </td>
                    </tr>
                    @foreach($category->subjects as $subject)
                    <tr>
                        <th scope="row" class="table-sub-row"></th>
                        <td class="table-sub-row border-end">
                            <span class="material-symbols-outlined p-0 m-0">
                                arrow_right
                                </span>
                            {{$subject->name}}</td>
                        <td class="table-sub-row">
                            <form action="{{ route('category.remove', ['sId' => $subject->id,'cId' =>$category->id ]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="badge text-bg-primary border-0">Remove</button>  
                            </form>
                        </td>
                        <td class="table-sub-row"></td>
                    </tr>
                    @endforeach  
                @endforeach  
                </tbody>
            </table>
            <div class="pagination-container">
                {{ $categories->appends(['keyword' => $keyword, 'count' => $count])->links() }}
            </div>
        </div>
    </div>
</div>
{{-- Modal Delete Category --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Category ?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <span id="categoryNameModal" class="fw-bold"></span> Category.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form id="categoryDeleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-primary">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

 <!-- Modal Add Subject To Category -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addSubjectForm" method="POST">
            @csrf
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addSubjectModalLabel">Select Subject</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <select name="class" class="px-2 py-1">
                <option value="11">11</option>
                <option value="12">12</option>
            </select>
            <hr>
                <div id="subCheck" class="form-check items">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-main">Save changes</button>
            </div>
            </form>
        </div>
    </div>
</div>

  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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

    const modalTitle = document.getElementById('addSubjectModalLabel');
    function onAddSubjectClicked(category) {
        modalTitle.innerHTML=`Select Subject for Category: ${category['name']}`;
        document.getElementById('addSubjectForm').action = `category/${category['id']}/add-subject`;

        // Make the AJAX GET request
        $.ajax({
            url: `/admin/category/${category['id']}/get-unselected-subject`,
            type: 'GET',
            success: function(response) {
                // Clear the existing list
                $('#subCheck').empty();

                // Append the subjects to the list
                $.each(response.data, function(index, subject) {
                    $('#subCheck').append(
                        '<input class="form-check-input" type="checkbox"  name="checkboxes[]" value="' + subject.id + '">'+
                        '<label class="form-check-label" for="flexCheckDefault">' + subject.name +
                        '</label><br/>');
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching subjects:', error);
                console.log(xhr);
                console.log(status);
                console.log('/category/' + category['id'] + '/get-unselected-subject');
            }
        });
    }

    function onCategoryDelete(category){
        const categoryNameModal = document.querySelector('#categoryNameModal').innerText = category['name'];
        const categoryDeleteForm = document.querySelector('#categoryDeleteForm');
        categoryDeleteForm.action =  `/category/${category['id']}`;
    }

    function onAccordionClick(){
        document.querySelector('.outter-error-text-container')?.remove();
    }

    document.getElementById('countSelect').addEventListener('change', function() {
        document.getElementById('searchForm').submit();
    });
    const orderElement = document.getElementById('orderId');
    function sortingClicked() {
        if(orderElement.value === 'ASC') {
            orderElement.value = 'DESC';
        } else {
            orderElement.value = 'ASC';
        }
        document.getElementById('searchForm').submit();
    }
</script>
@endsection
