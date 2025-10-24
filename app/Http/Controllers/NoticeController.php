<?php

namespace App\Http\Controllers;

use App\Actions\Notice\CreateNotice;
use App\Models\User;
use App\Models\Notice;
use App\Actions\Notice\GetNotice;
use App\Actions\Notice\UpdateNotice;
use App\Http\Requests\StoreNoticeRequest;

class NoticeController extends Controller
{
    public function __construct()
    {
        // Apply admin middleware to some methods
        $this->middleware('role:admin')->only(['create','store']);
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetNotice $getNotice)
    {
        $notices = $getNotice->execute()->paginate(5);
        $role = auth()->user()->role;
        if ($role == User::ADMIN) {
            return view('admin.pages.notices.notice_index', compact('notices'));
        } elseif ($role == User::STAFF) {

            return view('staff.pages.notices.notice_index', compact('notices'));
        } else {
            return view('student.pages.notices.notice_index', compact('notices'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.notices.notice_create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreNoticeRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreNoticeRequest $request,CreateNotice $createNotice)
    {
        $createNotice->execute($request->only(['title','description','file']));
        return redirect()->route('admin.notice.index')->with('sucessMsg', 'Uploaded sucessfull');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Notice  $notice
     * @return \Illuminate\Http\Response
     */
    public function show(Notice $notice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Notice  $notice
     * @return \Illuminate\Http\Response
     */
    public function edit(Notice $notice)
    {   
        return view('admin.pages.notices.notice_create')->with(['notice' => $notice]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateNoticeRequest  $request
     * @param  \App\Models\Notice  $notice
     * @return \Illuminate\Http\Response
     */
    public function update(StoreNoticeRequest $request, Notice $notice, UpdateNotice $updateNotice)
    {   
        $updateNotice->execute($notice, $request->all());
        return redirect()->route('admin.notice.index')->with('sucessMsg', 'Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Notice  $notice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect()->route('admin.notice.index')->with('sucessMsg', 'Deleted Successfully.');
    }
}
