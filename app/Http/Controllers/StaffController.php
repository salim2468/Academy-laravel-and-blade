<?php

namespace App\Http\Controllers;

use App\Actions\Staff\CreateStaff;
use App\Actions\Staff\GetStaff;
use App\Actions\Staff\UpdateStaff;
use App\Actions\Subject\GetSubject;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\Document;
use App\Models\Staff;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetStaff $getStaff, GetSubject $getSubject)
    {
        $params = request()->all();
        $count = request()->input('count',30);
        
        $searchText = request()->input('keyword');
        $oldSubjectValue = request()->input('subject');
        $oldJobRolesValue = request()->input('job_role');
        
        $staffs   = $getStaff->execute($params)->paginate(10);
        $subjects = $getSubject->execute()->get();
        $jobRoles = Staff::getJobRoles();

        return view('admin.pages.staffs.index')
            ->with(['staffs'=>$staffs])
            ->with(['subjects'=>$subjects])
            ->with(['jobRoles'=>$jobRoles])
            ->with(['searchText' => $searchText])
            ->with(['oldSubjectValue' => $oldSubjectValue])
            ->with(['oldJobRolesValue'=> $oldJobRolesValue]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $subjects      = Subject::all();
        $employeeTypes = Staff::getEmployeeTypes();
        $jobRoles      = Staff::getJobRoles();
        return view('admin.pages.staffs.create')
            ->with([
                'subjects'      => $subjects,
                'employeeTypes' => $employeeTypes,
                'jobRoles'      => $jobRoles,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreStaffRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, CreateStaff $createStaff)
    {
        DB::beginTransaction();
        $user = User::create([
            'email' => $request->email,
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'email_verification_code' => sha1(time()),
            'role' => 'staff',
        ]);
        $params = $request->all();
        $params['user_id'] = $user->id; 
        $createStaff->execute($params);
        DB::commit();
        return redirect()->back()->with('sucessMessage', 'Registered sucessfull');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Staff  $staff
     * @return \Illuminate\Http\Response
     */
    public function show(Staff $staff)
    {
        $staffDocuments = [];

        $document = Document::where('user_id',$staff->user->id)->get();
        foreach($document as $doc) {
            if($doc->document_type < 2) {
                $staffDocuments['citizen_ship'][] = $doc;
            } else {
                $staffDocuments['document'][] = $doc;
            }
        }
        $documentType = Document::STAFF_DOCUMENT_TYPE;

        return view('admin.pages.staffs.detail_page',
            compact('staff', 'staffDocuments', 'documentType')
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Staff  $staff
     * @return \Illuminate\Http\Response
     */
    public function edit(Staff $staff, GetSubject $getSubject)
    {
        $subjects = $getSubject->execute()->get();
        $employeeTypes = Staff::getEmployeeTypes();
        $jobRoles      = Staff::getJobRoles();

        return view('admin.pages.staffs.edit')
            ->with([
                'staff' => $staff,
                'subjects' => $subjects,
                'employeeTypes' => $employeeTypes,
                'jobRoles' => $jobRoles,
                ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateStaffRequest  $request
     * @param  \App\Models\Staff  $staff
     * @return \Illuminate\Http\Response
     */
    public function update(
        UpdateStaffRequest $request,
        Staff $staff,
        UpdateStaff $updateStaff
    )
    {
        $result = $updateStaff->execute($staff, request()->all());
        if ($result) {
            return redirect()->back()->with('successMessage', 'Updated sucessfull');
        }

        return redirect()->back()->with('errorMessage', 'Error Occurred');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Staff  $staff
     * @return \Illuminate\Http\Response
     */
    public function destroy(Staff $staff)
    {
        //
    }
    // documents methods
    public function showDocuments($staffId) {
        $documents =Document::where('user_id', $staffId)
            ->get();

        return view('staff.pages.documents.document_index')
        ->with([
            'documents' => $documents,
            'STAFF_DOCUMENT_TYPES' => Document::STAFF_DOCUMENT_TYPE
        ]);
    }
    public function storeDocuments() {
        $documents = Document::where('user_id', auth()->user()->id)
            ->get()->keyBy('document_type');

        return view('staff.pages.documents.document_create')
            ->with([
                'documents' => $documents->keyBy('document_type'),
                'DOCUMENT_TYPES' => Document::STAFF_DOCUMENT_TYPE,
                'userId' => auth()->user()->id
            ]);
    }

    // setting methods
    public function profile() 
    {
        $currentUser = Auth()->user();
        $currentStaff = Staff::where('user_id',$currentUser->id)->first();
        
        return view('staff.pages.settings.profile')
            ->with(['userData'=>$currentUser])
            ->with(['staffData'=>$currentStaff]);
    }

    public function account() {
        $currentUser = Auth()->user();

        return view('staff.pages.settings.account', compact('currentUser'));
    }
}
