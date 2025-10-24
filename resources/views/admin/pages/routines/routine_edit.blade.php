
@extends("admin.layouts.master")
@section('content')
<div class="page-block">
    <h5 class="page-block_title">Routines (Edit)</h5>
    <div class="page-block_inner">
        @include('common.alert')
        <form action="{{route('admin.routine.update',$routine->id)}}" method="POST" id = "formId">
            @csrf
            @method('PUT')
            <div class="row mt-2 mb-2">
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Category</label>
                    <select class="form-select" id="categoryDropdown" name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option 
                                value="{{ $category->id }}" 
                                {{$routine->category_id == $category->id ? 'selected' : ''}}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label class="form-label">Shift</label>
                    <select class="form-select" id="shiftDropdown" name="shift">
                        <option value="">Select Shift</option>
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
                    <label class="form-label">Subject</label>
                    <select class="form-select" id="subjectDropdown" name="subject_id">
                        <option value="">Select Subject</option>
                    </select>
                    @error('subject_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Day</label>
                    <select class="form-select" name="day">
                        <option value="">Select Day</option>
                        <option value="Sunday" {{$routine->day == 'Sunday' ? 'selected' : ''}}>Sunday</option>
                        <option value="Monday" {{$routine->day == 'Monday' ? 'selected' : ''}}>Monday</option>
                        <option value="Tuesday" {{$routine->day == 'Tuesday' ? 'selected' : ''}}>Tuesday</option>
                        <option value="Wednesday" {{$routine->day == 'Wednesday' ? 'selected' : ''}}>Wenesday</option>
                        <option value="Thursday" {{$routine->day == 'Thursday' ? 'selected' : ''}}>Thursday</option>
                        <option value="Friday" {{$routine->day == 'Friday' ? 'selected' : ''}}>Friday</option>
                    </select>
                    @error('day')
                    <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mt-2 mb-2">
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Start Time</label>
                    <input type="time" class="form-control"  aria-label="First name" name="start_time" value="{{$routine->start_time}}">
                    @error('start_time')
                    <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label class="form-label">End Time</label>
                    <input type="time" class="form-control"  name="end_time" value="{{$routine->end_time}}">
                    @error('end_time')
                    <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
          <button type="submit" class="btn btn-primary btn-main" onclick="submitForm()">Save Changes</button>
        </form>
      </div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function() {
        const categoryId = "{{ $routine->category_id }}";
        const routineSubjectId = "{{ $routine->subject_id }}";
        // render category and corrsponding subject of selected routines while rendering
        dropdownValueChanged(categoryId, routineSubjectId);
    });    

    // populate subjects corresponding to cateogory when category change
    document.getElementById('categoryDropdown').addEventListener('change', function () {
        const categoryId = this.value;
        dropdownValueChanged(categoryId);
    });

    function dropdownValueChanged(categoryId, routineSubjectId = null) {
        const categories = @json($categories);  
        const subjectDropdown = document.getElementById('subjectDropdown');
        subjectDropdown.innerHTML = '<option value="">Select Subject</option>';

        if (categoryId) {
            var subjects = categories.find(category => category.id == categoryId).subjects;
            subjects.forEach(subject => {
                var option = document.createElement('option');
                option.value = subject.id;
                option.textContent = subject.name;
                if(routineSubjectId !== null ) {
                    if (subject.id == routineSubjectId) {
                        option.selected = true;
                    }
                }
                    subjectDropdown.appendChild(option);
            });
        }
    }

</script>
@endsection
