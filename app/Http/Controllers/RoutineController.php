<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Actions\Category\GetCategory;
use App\Actions\Routine\CreateRoutine;
use App\Actions\Routine\GetRoutine;
use App\Actions\Routine\UpdateRoutine;
use App\Http\Requests\StoreRoutineRequest;
use App\Http\Requests\UpdateRoutineRequest;

class RoutineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, GetCategory $getCategory, GetRoutine $getRoutine)
    {
        $categories = $getCategory->execute()->get();
        $params['category_id'] =  $request->input('category_id', $categories[0]->id);
        $params['shift'] = $request->input('shift', 'Morning');
        $data = $getRoutine->execute($params, 'start_time')->with('subject')->get();
        // $data = Routine::where('category_id', $request->input('category_id',$categories[0]->id))->with('subject')->orderBy('start_time','ASC')->get();
        $routines = $data->groupBy('day');
        return view('admin.pages.routines.routine_index', compact('routines', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::with('subjects')->get();
        $routines = [];

        return view('admin.pages.routines.routine_create', compact('categories', 'routines'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreRoutineRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRoutineRequest $request, CreateRoutine $createRoutine)
    {

        $createRoutine->execute(
            $request->only(['category_id', 'subject_id', 'start_time', 'end_time', 'day', 'shift'])
        );
        // Routine::create(
        //     $request->only(['category_id', 'subject_id', 'start_time', 'end_time', 'day'])
        // );
        $category_id = $request->category_id;
        
        return redirect()->route('admin.routine.create', compact('category_id'))
            ->with('sucessMessage', 'Added sucessfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Routine  $routine
     * @return \Illuminate\Http\Response
     */
    public function show(Routine $routine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Routine  $routine
     * @return \Illuminate\Http\Response
     */
    public function edit(Routine $routine)
    {
        $categories = Category::with('subjects')->get();

        return view('admin.pages.routines.routine_edit', compact('categories', 'routine'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateRoutineRequest  $request
     * @param  \App\Models\Routine  $routine
     * @return \Illuminate\Http\Response
     */
    public function update(
        UpdateRoutineRequest $request,
        Routine $routine,
        UpdateRoutine $updateRoutine
    ) {
        $updateRoutine->execute($routine, $request->all());

        return redirect()->route('admin.routine.index')->with('sucessMessage', 'Updated sucessfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Routine  $routine
     * @return \Illuminate\Http\Response
     */
    public function destroy(Routine $routine)
    {
        $routine->delete();

        return redirect()->route('admin.routine.index')->with('successMessage', 'Deleted sucessfully');
    }

    public function getRoutine($slug1, $slug2, $slug3, GetRoutine $getRoutine)
    {
        $params['category_id'] = $slug1;
        $params['shift'] =  $slug2;
        $params['day'] = $slug3;
        
        $data = $getRoutine->execute($params, 'start_time')->with('subject')->get();

        return response(['data' => $data]);
    }
}
