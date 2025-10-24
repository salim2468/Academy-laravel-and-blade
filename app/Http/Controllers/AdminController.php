<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Actions\Student\GetStudent;
use App\Actions\Category\GetCategory;
use App\Actions\Staff\GetStaff;
use App\Actions\Student\StudentSummary;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(GetStudent $getStudent, GetStaff $getStaff){
        $count = request()->input('count',10);
        $params = [];
        $students = $getStudent->execute($params)->paginate($count);
        $staffs = $getStaff->execute($params)->paginate($count);
        $studentCount = Student::count();
        $staffCounts = Staff::select('job_role', DB::raw('COUNT(*) as count'))
            ->groupBy('job_role')
            ->get();
        $count = ['studentCount' => $studentCount, 'staffCounts' => $staffCounts];
        $imgUrl = Staff::IMG_URL;
        return view('admin.pages.dashboard')
            ->with('students', $students)
            ->with('staffs', $staffs)
            ->with('count', $count)
            ->with('imgUrl', $imgUrl);
    }

    public function studentSummary(GetCategory $getCategory) {
        $categories = $getCategory->execute()->get();
        return view('admin.pages.graphs.student_graph',compact('categories'));
    }

    public function getGraphData(StudentSummary $studentSummary) {
        $data = $studentSummary->execute(request('option','category'));
        
        return response(['data'=>$data]);
    }
}
