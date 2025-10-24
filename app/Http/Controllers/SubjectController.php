<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Subject;
use App\Models\Category;
use App\Actions\Subject\GetSubject;
use App\Actions\Subject\CreateSubject;
use App\Actions\Subject\UpdateSubject;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetSubject $getSubject)
    {
        $order = request()->input('order', 'ASC');
        $sort = request()->input('sort', 'name');
        $count = request()->input('count', 50);
        $keyword = request()->input('keyword', '');

        // $params['keyword'] = request('keyword');
        $params['keyword'] = $keyword;
        $subjects = $getSubject->execute($params, $sort ,$order)->with('categories')->paginate($count);
        $categories = Category::all();
        return view('admin.pages.subjects.subject_index', compact('subjects','categories','count','keyword'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSubjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSubjectRequest $request, CreateSubject $createSubject)
    {
        // previous code
        /*
            $subject = Subject::create([
                'name' => $request->input('name')
            ]);
            $subject->categories()->attach($request->input('category_id'),['class' => $request->class]);
        */
        try {
            $createSubject->execute($request->all());
        } catch (Exception $e) {
            return redirect()->back()->with('errorMessage', $e->getMessage());
        }
        return redirect()->back()->with('sucessMessage', 'Created New Subject Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function show(Subject $subject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function edit(Subject $subject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSubjectRequest  $request
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function update(
        UpdateSubjectRequest $request, 
        Subject $subject,
        UpdateSubject $updateSubject
    )
    {
        // previous code
        /*
            $subject = $subject->update([
                'name' => request('name'.$subject->id)
            ]); 
        */
        $updateSubject->execute($subject, $request->all());

        return redirect()->route('subject.index')->with('sucessMessage', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subject.index')->with('sucessMessage', 'Subject Deleted Successfully');
    }
}
