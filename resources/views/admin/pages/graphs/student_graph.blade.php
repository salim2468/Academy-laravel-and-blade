
@extends("admin.layouts.master")
@section('content')
<div>
    <h5 class="page-block_title">Summary-Student</h5>
    <div class="page-block_inner">
        <div class="row mt-2 mb-2 d-flex flex-wrap" >
            <div class="col m-w-15r">
                <label class="form-label text-s">Category</label>
                <select class="form-select" id="categoryDropdown" name="category_id">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <div class="col m-w-15r">
                <label class="form-label text-s">Grade</label>
                <select class="form-select" id="gradeDropdown" name="shift">
                    <option value="">Select Grade</option>
                    <option value=11>11</option>
                    <option value=12>12</option>
                </select>
                @error('shift')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <div class="col m-w-15r">
                <label class="form-label text-s">Shift</label>
                <select class="form-select" id="shiftDropdown" name="shift">
                    <option value="">Select Shift</option>
                    <option value="Morning" >Morning</option>
                    <option value="Day">Day</option>
                </select>
                @error('shift')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <div class="col m-w-15r">
                <label class="form-label text-s">Shift</label>
                <select class="form-select" id="shiftDropdown" name="shift">
                    <option value="">Select Shift</option>
                    <option value="Morning" >Morning</option>
                    <option value="Day">Day</option>
                </select>
                @error('shift')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="radio" name="option" id="flexRadioDefault1" value="category" >
            <label class="form-check-label" for="flexRadioDefault1">
              Category
            </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="option" id="flexRadioDefault2" value="grade" checked>
        <label class="form-check-label" for="flexRadioDefault2">
            Grade
        </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="option" id="flexRadioDefault3" value="faculty">
            <label class="form-check-label" for="flexRadioDefault3">
                Faculty
            </label>
        </div>

        <div class="d-flex justify-content-end">
            <button class="input-group-text"  type="submit" onclick="onSearchedClicked()">Search</button>
        </div>
        <canvas id="myChart"></canvas>
    </div>
</div> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 
<script src="{{asset('js/graph.js')}}"></script>
<script>
    const canvas1 = $('#myChart');

    $('input[name="option"]').change(function () {
        getData();
    });

    $(document).ready(function() {
        getData();
    });

    function getData() {
        const selectedOption = $('input[name="option"]:checked').val();
        $.ajax({
            url: `/admin/student-summary`,
            type: 'GET',
            data: {
                option: selectedOption,
            },
            success: function(response) {
                renderChart(response.data, canvas1, 'Student in Each Grade', 'name', 'count');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching subjects:', error);
            }
        });         
    }
function onSearchedClicked() {
    getData();
}
</script>         
@endsection
