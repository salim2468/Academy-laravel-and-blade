
@extends("admin.layouts.master")
@section('content')
<div class="page-block">
    <h5 class="page-block_title">Routines</h5>
    <div class="page-block_inner">
        @include('common.alert')
        <form action="{{route('admin.routine.store')}}" method="POST" id = "formId">
            @csrf
            <div class="row mt-2 mb-2">
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Category</label>
                    <select class="form-select" id="categoryDropdown" name="category_id">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                        <option value="Morning" {{ old('shift') == 'Morning' ? 'selected' : '' }}>Morning</option>
                        <option value="Day" {{ old('shift') == 'Day' ? 'selected' : '' }}>Day</option>
                    </select>
                    @error('shift')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mt-2 mb-2">
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Day</label>
                    <select class="form-select" name="day" id="dayDropdown">
                        <option value="">Select Day</option>
                        <option value="Sunday" {{ old('day') == 'Sunday' ? 'selected' : '' }}>Sunday</option>
                        <option value="Monday" {{ old('day') == 'Monday' ? 'selected' : '' }}>Monday</option>
                        <option value="Tuesday" {{ old('day') == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                        <option value="Wednesday" {{ old('day') == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                        <option value="Thursday" {{ old('day') == 'Thrusday' ? 'selected' : '' }}>Thursday</option>
                        <option value="Friday" {{ old('day') == 'Friday' ? 'selected' : '' }}>Friday</option>
                        <option value="Saturday" {{ old('day') == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                    </select>
                    @error('day')
                    <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label class="form-label">Subject</label>
                    {{-- <input type="number" class="form-control"  name="subject_id"> --}}
                    <select class="form-select" id="subjectDropdown" name="subject_id">
                        <option value="">Select Subject</option>
                    </select>
                    @error('subject_id')
                    <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
            </div>
            <div class="row mt-2 mb-2">
                <div class="col">
                    <label for="exampleInputEmail1" class="form-label">Start Time</label>
                    <input type="time" class="form-control" name="start_time" value="{{old('start_time')}}">
                    @error('start_time')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label class="form-label">End Time</label>
                    <input type="time" class="form-control"  name="end_time" value="{{old('end_time')}}">
                    @error('end_time')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-main" onclick="submitForm()">Add</button>
        </form>
    </div>
        {{-- @include('student.components.dashboard.routine_component') --}}
        <div  class="schedule-container d-none" style="">
            <div class="d-flex justify-content-between bg mx-3 title-section">
                <span class="color-main"> Schedule</span>
                <div class="d-flex">
                    <span disabled class="material-symbols-outlined" onclick="onDayChange('prev')">
                        chevron_left
                    </span>
                    <span id="dayText">Today</span>
                    <span class="material-symbols-outlined" onclick="onDayChange('next')">
                        chevron_right
                    </span>
                </div>
            </div>
            <div class="schedule-list">
                @forelse($routines as $routine)
                <div class="d-flex flex-column px-3 py-1 my-2 rounded-2 text-m bg-light-secondary">
                    <div class="d-flex justify-content-between fw-bold my-1">
                    <span>{{$routine->subject->name}}</span>
                    <span>{{$routine->start_time}}-{{$routine->end_time}}</span>
                    </div>
                    <span>Teacher: <span class="fw-bold">Jame</span></span>
                </div>
                @empty
                <p class="text-center my-5">No data</p>
                @endforelse
        </div>
    </div>
</div>
<script>
    let categoryId = null;
    let shift = null;
    let day = null;
    // handle category dropdown change
    document.getElementById('categoryDropdown').addEventListener('change', function () {
        const categories = @json($categories);  
        categoryId = this.value;
        const subjectDropdown = document.getElementById('subjectDropdown');
        subjectDropdown.innerHTML = '<option value="">Select Subject</option>';
        
        // filter subject on the basis of selected category
        if (categoryId) {
            var subjects = categories.find(category => category.id == categoryId).subjects;
            subjects.forEach(subject => {
                var option = document.createElement('option');
                option.value = subject.id;
                option.textContent = subject.name;
                subjectDropdown.appendChild(option);
            });
        }
        showRoutine();
    });
    // handle shiftDropdown change
    document.getElementById('shiftDropdown').addEventListener('change', function () {
        shift = this.value;
        showRoutine();
    });
    document.getElementById('dayDropdown').addEventListener('change', function () {
        day = this.value;
        updateDayText();
        showRoutine();
    });
    // show/hide routine section
    function showRoutine() {
        if(categoryId && shift && day) {
            getRoutineOfSelectedDay();
            document.querySelector('.schedule-container').classList.remove('d-none');
        } else {
            document.querySelector('.schedule-container').classList.add('d-none');
        }
    }

    // to display routine of selected category 
    const todayDate = new Date();
    const dayOfWeek = todayDate.getDay(); // Day of the week
    const weekDays = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    const today = weekDays[dayOfWeek];
    let pointer = weekDays.indexOf(today);

    function onDayChange(value) {
        console.log('onchange');
        if(value === 'next') {
            pointer = pointer === 6 ? 0 : pointer + 1;
        } else if(value === 'prev') {
            pointer = pointer === 0 ? 6 :pointer - 1
        }
        day = weekDays[pointer];
        $('#dayDropdown').val(day);
        updateDayText();
        getRoutineOfSelectedDay();
    }

    function updateDayText() {
        pointer = weekDays.indexOf(day);
        $('#dayText').text(weekDays[pointer] === today ? 'Today' : `${weekDays[pointer]}`);
    }

    function getRoutineOfSelectedDay() {
      // clearing existing content
      $('.schedule-list').empty();
      // showing loader
      $('.schedule-list').append(
        '<div class="px-auto my-5 d-flex">'+ 
          '<div class="spinner-border mx-auto" role="status">'+
            '<span class="visually-hidden">Loading...</span>'+
          '</div>'+
        '</div>'
      );
  
      // Make the AJAX GET request
      $.ajax({
          url: `/admin/routine/category/${categoryId}/shift/${shift}/day/${day}`,
          type: 'GET',
          success: function(response) {
            console.log(response.data);
              // Clear the existing content
              $('.schedule-list').empty();
              
              // if no data
              if(!response.data.length){
                $('.schedule-list').append('<p class="text-center my-5">No data</p>');
                return
              }
  
              // if data, appending to list
              $.each(response.data, function(index, day) {
  
                $('.schedule-list').append(
                  '<div class="d-flex flex-column px-3 py-1 my-2 rounded-2 text-m bg-light-secondary">'+
                    '<div class="d-flex justify-content-between fw-bold my-1">'+
                      `<span>${day.subject.name}</span>`+
                      `<span>${day.start_time}-${day.end_time}</span>`+
                    '</div>'+
                    '<span>Teacher: <span class="fw-bold">Jame</span></span>'+
                  '</div>'
                  );
              });
          },
          error: function(xhr, status, error) {
              console.error('Error fetching subjects:', error);
          }
      });
    }
  </script>
@endsection
