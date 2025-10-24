
@extends("admin.layouts.master")

@section('content')

<div class="page-block">
    <h5 class="page-block_title">Routines</h5>
    <div class="page-block_inner">
        @include('common.alert')
        <form 
            class="d-flex flex-wrap pt-2" 
            id="searchForm" 
            action="{{route('admin.routine.index')}}" 
            method="GET">
            @csrf
            <select 
                class="form-select form-select-sm mb-3 width-15 m-w-15r" 
                id="categoryDropdown"  
                aria-label="Small select example" 
                name="category_id"
                onchange="submitForm()">
                @foreach($categories as $category) 
                    <option 
                        value="{{$category->id}}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{$category->name}}
                    </option>
                @endforeach
            </select> 
            <select 
            class="form-select form-select-sm mb-3 width-5 m-w-7r ms-1" 
                name="shift"
                onchange="submitForm()">
                <option value="Morning">Morning</option>
                <option value="Day">Day</option>
            </select>

        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">#</th>
                        <th scope="col">
                            Subject
                        </th>
                        <th scope="col">From</th>
                        <th scope="col">To</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($routines as $day => $subRoutine)
                    <td colspan="5" class="table-sub-row">
                        {{ $day }}
                    </td>
                    @foreach($subRoutine as $routine)
                    <tr>
                        <td scope="row" class="border-end text-center width-5">{{$loop->iteration}}</td>
                        <td class="border-end w-50">{{$routine->subject->name}}</td>
                        <td class="border-end width-10">{{$routine->start_time}}</td>
                        <td class="border-end width-10">{{$routine->end_time}}</td>
                        <td class="width-3">
                            <span class="material-symbols-outlined" data-bs-toggle="dropdown">
                                more_vert
                            </span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{route('admin.routine.edit',$routine->id)}}">Edit</a></li>
                                <form action="{{route('admin.routine.destroy',$routine->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="dropdown-item">Delete</button>
                                </form>
                            </ul>
                        </td>
                    </tr>
                    @endforeach
                    @empty
                        <td colspan="5" class="text-center">No data</td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    const searchForm = document.querySelector('#searchForm');
    function submitForm() {
        searchForm.submit();
    }
</script>
@endsection
