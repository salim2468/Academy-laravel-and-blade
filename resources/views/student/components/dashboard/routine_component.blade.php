<div  class="dashboard-schedule">
  <div class="d-flex justify-content-between bg mx-3">
    <span class="color-main"> Schedule</span>
    <div class="d-flex">
      <span class="material-symbols-outlined" onclick="onDayChange('prev')">
        chevron_left
      </span>
      <span id="dayText" class="w-90p text-center">Today</span>
      <span class="material-symbols-outlined" onclick="onDayChange('next')">
        chevron_right
      </span>
    </div>
  </div>
  <div class="dashboard-schedule-list">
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

<script>
  const todayDate = new Date();
  const dayOfWeek = todayDate.getDay(); // Day of the week
  const weekDays = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
  const today = weekDays[dayOfWeek];
  let pointer = weekDays.indexOf(today);
  
  function onDayChange(value) {
    if(value === 'next') {
      pointer = pointer === 6 ? 0 : pointer + 1;
    } else if(value === 'prev') {
      pointer = pointer === 0 ? 6 :pointer - 1
    }
    updateDayText();
    getRoutineOfSelectedDay();
  }

  function updateDayText() {
    $('#dayText').text(weekDays[pointer] === today ? 'Today' : `${weekDays[pointer]}`);
  }
      
  function getRoutineOfSelectedDay() {
    // clearing existing content
    $('.dashboard-schedule-list').empty();
    // showing loader
    $('.dashboard-schedule-list').append(
      '<div class="px-auto my-5 d-flex">'+ 
        '<div class="spinner-border mx-auto" role="status">'+
          '<span class="visually-hidden">Loading...</span>'+
        '</div>'+
      '</div>'
    );

    // Make the AJAX GET request
    user = {!! json_encode(Auth::user()->student) !!};
    console.log(user);
    $.ajax({
        url: `/student/routine/category/${user.category_id}/shift/${user.shift}/day/${weekDays[pointer]}`,
        type: 'GET',
        success: function(response) {
          console.log(response.data);
            // Clear the existing content
            $('.dashboard-schedule-list').empty();
            
            // if no data
            if(!response.data.length){
              $('.dashboard-schedule-list').append('<p class="text-center my-5">No data</p>');
              return
            }

            // if data, appending to list
            $.each(response.data, function(index, day) {

              $('.dashboard-schedule-list').append(
                `<div class="d-flex flex-column px-3 py-1 my-2 rounded-2 text-m bg-light-secondary">
                  <div class="d-flex justify-content-between fw-bold my-1">
                    <span>${day.subject.name}</span>
                    <span>${day.start_time}-${day.end_time}</span>
                  </div>
                  <span>Teacher: <span class="fw-bold">Jame</span></span>
                </div>`
                );
            });
        },
        error: function(xhr, status, error) {
            console.error('Error fetching subjects:', error);
        }
    });
  }
</script>