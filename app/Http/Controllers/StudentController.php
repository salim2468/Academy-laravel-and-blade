<?php

namespace App\Http\Controllers;

use App\Actions\Category\GetCategory;
use Exception;
use App\Models\User;
use App\Models\Student;
use App\Actions\Student\GetStudent;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Actions\Student\UpdateStudent;
use App\Http\Requests\StoreStudentRequest;
use App\Mail\StudentEmailVerificationMail;
use App\Models\Document;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetStudent $getStudent, GetCategory $getCategory)
    {   
        $params = request()->all();
        $count = request()->input('count',30);
        
        $studentList = $getStudent->execute($params)->paginate($count);
        
        $searchText = request()->input('keyword');
        $oldGradeValue = request()->input('grade');
        $oldFacultyValue = request()->input('faculty');
        $oldBatchValue = request()->input('batch');
        $categories = $getCategory->execute()->get();

        $oldCategoryValue = request()->input('category_id');


        return view('admin.pages.students.index')
        ->with(['studentList' => $studentList])
        ->with(['searchText'=>$searchText])
        ->with(['oldGradeValue'=>$oldGradeValue])
        ->with(['oldFacultyValue'=>$oldFacultyValue])
        ->with(['categories'=>$categories])
        ->with(['oldCategoryValue'=>$oldCategoryValue])
        ->with(['oldBatchValue'=>$oldBatchValue]);
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(GetCategory $getCategory)
    {
        $categories = $getCategory->execute()->get();
        
        return view('admin.pages.students.create')->with(['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreStudentRequest $request)
    {    
        try {
            $user = User::create([
                'email' => $request->email,
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'email_verification_code' => sha1(time()),
            ]);
            Student::create([
                'fullName' => $request->fullName,
                'gender' => $request->gender,
                'mobileNumber' => $request->mobileNumber,
                'temporaryAddress' => $request->temporaryAddress,
                'permanentAddress' => $request->permanentAddress,
                'parentName' => $request->parentName,
                'parentMobileNumber' => $request->parentMobileNumber,
                'faculty' => $request->faculty,
                'shift' => $request->shift,
                'code' => $request->code,
                'grade' => $request->grade,
                'user_id' => $user->id,
                'category_id' => $request->category_id,
                'batch' => $request->batch,
            ]);
            Mail::to('student@gmail.com')->send(new StudentEmailVerificationMail($user));
        } catch (Exception $e) {
            return redirect()->back()->with('errorMessage', $e->getMessage());
        }
        return redirect()->back()->with('sucessMessage', 'Registered sucessfull');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Student $student)
    {   
        $studentDocument = [];
        $document = Document::where('user_id',$student->user->id)->get();

        foreach($document as $doc) {
            if($doc->document_type < 2) {
                $studentDocument['citizenship'][] = $doc;
            } else {
                $studentDocument['document'][] = $doc;
            }
        }
        $documentType = Document::DOCUMENT_TYPE;

        return view('admin.pages.students.detail_page',
            compact('student', 'studentDocument', 'documentType')
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(GetStudent $getStudent, $id, GetCategory $getCategory)
    {
        $params['id'] = $id;
        $student = $getStudent->execute($params)->first();
        $categories = $getCategory->execute()->get();

        return view('admin.pages.students.edit')->with(['student'=>$student, 'categories'=>$categories]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Student $student, UpdateStudent $updateStudent)
    {
        $result = $updateStudent->execute($student, request()->all());
        if ($result) {
            return redirect()->back()->with('successMessage', 'Updated sucessfull');
        }

        return redirect()->back()->with('errorMessage', 'Error Occurred');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $user = Student::find($id)->user;
        
        if (File::exists($user['profile_path'])) {
            File::delete($user['profile_path']);
        } 
        $user->delete();
        return redirect()->route('student.index')->with('successMessage', 'Updated sucessfull');

    }

    public function studentByClassAndFaculty(GetStudent $getStudent, $class, $faculty){
        $searchText = request('keyword');
        $params['keyword'] = $searchText;
        $params['grade'] = $class;
        $params['faculty'] = $faculty;

        $count = request()->input('count', 10);
        $studentList = $getStudent->execute($params)->paginate($count);
        return view('admin.pages.students.studentList')
            ->with('studentList',$studentList)
            ->with('grade', $class)
            ->with('faculty', $faculty)
            ->with('searchText', $searchText);
    }

    public function profile() 
    {
        $currentUser = Auth()->user();
        $currentStudent = Student::where('user_id',$currentUser->id)->first();
        
        return view('student.pages.settings.profile')->with(['userData'=>$currentUser])->with(['studentData'=>$currentStudent]);
    }
    
    public function account() {
        $currentUser = Auth()->user();

        return view('student.pages.settings.account', compact('currentUser'));
    }
    // TEST
    public function studentTest(GetStudent $getStudent){
        $sort =  request()->input('sort','id');
        $order =  request()->input('order','desc');
        $params = ['keyword'=>'Mar'];
        $data = $getStudent->execute($params)->paginate(5);
        return response(['data'=>$data]);
        return view('test')->with('data',$data);
    }
}
