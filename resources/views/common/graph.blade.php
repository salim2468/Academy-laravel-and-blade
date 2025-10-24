<div>
  <div class="d-flex flex-wrap overflow-auto">
    <div class="d-flex justify-content-center box-50 overflow-scroll min-h-200p max-h-300p min-w-300p">
      <canvas id="myChart"   style="" ></canvas>
    </div>
      <div class="d-flex justify-content-center box-50 overflow-scroll min-h-200p max-h-300p min-w-300p">
      <canvas id="myChart2"  style=""></canvas>
    </div>
  </div>
    <div class="btn-container mt-3">
      <a class="view-btn" href="{{route('admin.graph')}}">View More</a>
    </div>
</div>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{asset('js/graph.js')}}"></script>

  <script>
    const canvas1 = document.getElementById('myChart');
    const canvas2 = document.getElementById('myChart2');

    $.ajax({
      url: `/admin/student-category-summary`,
      type: 'GET',
      success: function(response) {
        const formattedStudentCountByGrade = {'11':response.data.student_count_by_grade}
        renderChart(formattedStudentCountByGrade, canvas1, 'Student in Each Grade', 'grade', 'count', false);
        renderChart(response.data.student_count_by_faculty, canvas2, 'Student in Each Faculty', 'name', 'count' ,false);
      },
      error: function(xhr, status, error) {
          console.error('Error fetching subjects:', error);
      }
    });
</script>

  
