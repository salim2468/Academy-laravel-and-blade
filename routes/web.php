<?php

use App\Models\Notice;
use App\Models\Routine;
use App\Models\Student;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\NoticeController;
use App\Mail\StudentEmailVerificationMail;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProgramEventController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Website\WebsiteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/test', function () {
    return view('welcome');
});


Route::get('/login', [UserController::class,'login'])->name('login')->middleware('guest');
Route::post('/login', [UserController::class,'doLogin']);

Route::get('/register', [UserController::class,'register'])->name('register');
Route::post('/register', [UserController::class,'doRegister']);

Route::get('/logout', [UserController::class,'logout'])->name('logout');

// Email verification routes
Route::get('/verify', [UserController::class,'emailVerify']);
Route::get('/email-not-verify', [UserController::class,'emailNotVerify'])->name('emailNotVerify');
Route::get('/email-resend', [UserController::class,'emailVerificationResend'])->name('emailVerificationResend');



Route::middleware(['auth','role:admin','prevent-back-history'])->prefix('admin')->group(function (){
    Route::get('/',[AdminController::class,'index'])->name('admin.index');       

    // student
    Route::resource('student', StudentController::class);
    Route::get('/student/{class}/{faculty}', [StudentController::class,'studentByClassAndFaculty'])->name('student.studentByClassAndFaculty');    
    
        
    Route::put('/user/profile/{id}', [UserController::class,'uploadImage'])->name('user.updateProfileImage');
    
    // document
    Route::post('/user/document/{userId}', [DocumentController::class,'uploadDocument'])->name('document.uploadDocument');    
    Route::delete('/document/{docId}', [DocumentController::class,'destroy'])->name('document.destroy');
    Route::put('/user/document/{userId}', [DocumentController::class,'updateDocument'])->name('document.updateDocument');    

    // courses
    Route::get('/course',[CourseController::class,'index'])->name('course.index');

    // category
    Route::resource('category', CategoryController::class);
    Route::get('/category/{categoryId}/get-unselected-subject', [CategoryController::class, 'getUnselectedSubject'])->name('category.getUnselectedSubject');
    Route::post('/category/{categoryId}/add-subject', [CategoryController::class, 'addSubject'])->name('category.addSubject');
    Route::delete('/subject/{sId}/category/{cId}', [CategoryController::class, 'remove'])->name('category.remove');

    // subjects
    Route::resource('subject', SubjectController::class);

    // notices
    Route::get('/notice',[NoticeController::class,'index'])->name('admin.notice.index');
    Route::get('/notice/create',[NoticeController::class,'create'])->name('admin.notice.create');
    Route::post('/notice',[NoticeController::class,'store'])->name('admin.notice.store');
    Route::get('/notice/{notice}/edit',[NoticeController::class,'edit'])->name('admin.notice.edit');
    Route::put('/notice/{notice}',[NoticeController::class,'update'])->name('admin.notice.update');
    Route::delete('/notice/{notice}',[NoticeController::class,'destroy'])->name('admin.notice.destroy');

    // routines
    Route::post('/routine',[RoutineController::class,'store'])->name('admin.routine.store');
    Route::get('/routine',[RoutineController::class,'index'])->name('admin.routine.index');
    Route::get('/routine/create',[RoutineController::class,'create'])->name('admin.routine.create');
    Route::get('/routine/{routine}/edit',[RoutineController::class,'edit'])->name('admin.routine.edit');
    Route::put('/routine/{routine}',[RoutineController::class,'update'])->name('admin.routine.update');
    Route::delete('/routine/{routine}',[RoutineController::class,'destroy'])->name('admin.routine.destroy');
    Route::get('/routine/category/{slug1}/shift/{slug2}/day/{slug3}', [RoutineController::class,'getRoutine'])->name('student.routine.search');

    //graph
    Route::get('/student-category-summary',[CategoryController::class, 'getCategoryStudentCounts'])->name('category.getStudentCounts');
    Route::get('/graph',[AdminController::class, 'studentSummary'])->name('admin.graph');
    Route::get('/student-summary',[AdminController::class, 'getGraphData']);

    // program events
    Route::get('/event',[ProgramEventController::class, 'index'])->name('admin.event.index');
    Route::get('/event/create',[ProgramEventController::class, 'create'])->name('admin.event.create');
    Route::post('/event',[ProgramEventController::class, 'store'])->name('admin.event.store');
    Route::get('/event/{event}/edit',[ProgramEventController::class, 'update'])->name('admin.event.update');
    Route::get('/event/{programEvent}',[ProgramEventController::class, 'show'])->name('admin.event.show');

    // staff
    Route::resource('staff', StaffController::class);
});

Route::middleware(['auth','emailVerify'])->group(function (){
    Route::post('/changePassword', [UserController::class, 'changePassword'])->name('student.changePassword');
    Route::post('/changeEmail', [UserController::class, 'sendVerificationCodeForEmailChange'])->name('student.changeEmail');
    Route::post('/verifyCode', [UserController::class, 'verifyVerificationCodeForEmailChange'])->name('student.changePassword');

    Route::post('/user/document/{userId}', [DocumentController::class,'uploadDocument'])->name('document.uploadDocument');
    Route::put('/user/document/{userId}', [DocumentController::class,'updateDocument'])->name('document.updateDocument');    

});

Route::middleware(['auth','role:student','emailVerify'])->prefix('student')->group(function (){
    Route::get('/', function () {
        $user = auth()->user();
        $notices = Notice::paginate(3);
        $routines = Routine::where('category_id', 5)->where('day',date('l'))->get();
        return view('student.pages.dashboard',compact('user','notices','routines'));
    })->name('student.dashboard');

    Route::get('/setting/profile',[StudentController::class, 'profile'])->name('student.profile');
    Route::get('/setting/account',[StudentController::class, 'account'])->name('student.account');
    
    // document
    Route::get('/document/{studentId}', [\App\Http\Controllers\Student\DocumentController::class, 'show'])->name('student.document.show');
    Route::get('/document', [\App\Http\Controllers\Student\DocumentController::class, 'create'])->name('student.document.create');

    // notice
    Route::get('/notice',[NoticeController::class,'index'])->name('student.notice.index');
    
    // routine
    Route::get('/routine/category/{slug1}/shift/{slug2}/day/{slug3}', [RoutineController::class,'getRoutine'])->name('student.routine.search');
}); 

Route::middleware(['auth','role:staff','emailVerify'])->prefix('staff')->group(function (){
    Route::get('/', function () {
        // $user = auth()->user();
        $notices = Notice::paginate(3);
        // $routines = Routine::where('category_id', 5)->where('day',date('l'))->get();
        return view('staff.pages.dashboard', compact('notices'));
    })->name('staff.dashboard');

    Route::get('/setting/profile',[StaffController::class, 'profile'])->name('staff.profile');
    Route::get('/setting/account',[StaffController::class, 'account'])->name('staff.account');

    // document
    // TODO Make seperate folder for StaffController as StudentController in Controller folder 
    Route::get('/document/{staffId}',  [\App\Http\Controllers\StaffController::class, 'showDocuments'])->name('staff.document.show');
    Route::get('/document', [\App\Http\Controllers\StaffController::class, 'storeDocuments'])->name('staff.document.create');  

     // notice
     Route::get('/notice',[NoticeController::class,'index'])->name('staff.notice.index');
    
});

// websites
Route::get('/',[WebsiteController::class,'index'])->name('website.index');
Route::get('/course',[WebsiteController::class,'course'])->name('website.course');
Route::get('/about',[WebsiteController::class,'about'])->name('website.about');
Route::get('/contact',[WebsiteController::class,'contact'])->name('website.contact');
Route::get('/event',[WebsiteController::class,'event'])->name('website.event');
Route::get('/event/{event}',[WebsiteController::class,'eventShow'])->name('website.event.show');




// TEST
Route::get('user_test',[UserController::class,'userTest']);
Route::get('student_test',[StudentController::class,'studentTest']);
Route::get('mail',function(){
    Mail::to('student@gmail.com')->send(new StudentEmailVerificationMail());
    // return new StudentEmailVerificationMail();
});

