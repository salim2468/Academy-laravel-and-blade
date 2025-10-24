<?php

namespace App\Http\Controllers;

use App\Actions\ProgramEvent\CreateProgramEvent;
use App\Actions\ProgramEvent\GetProgramEvent;
use App\Http\Requests\StoreProgramEventRequest;
use App\Http\Requests\UpdateProgramEventRequest;
use App\Models\ProgramEvent;
use Illuminate\Console\Scheduling\Event;

class ProgramEventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetProgramEvent $programEvent)
    {
        $events = $programEvent->execute([], 'date', 'DESC')->paginate(10);

        return view('admin.pages.program_events.event_index')->with(['events'=>$events]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('admin.pages.program_events.event_create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProgramEventRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProgramEventRequest $request, CreateProgramEvent $programEvent)
    {

        $programEvent->execute($request->only(['title','description','date','image_path']));
        return redirect()->route('admin.event.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProgramEvent  $programEvent
     * @return \Illuminate\Http\Response
     */
    public function show(ProgramEvent $programEvent)
    {
        return view('admin.pages.program_events.event_show')->with(['event' => $programEvent]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProgramEvent  $programEvent
     * @return \Illuminate\Http\Response
     */
    public function edit(ProgramEvent $programEvent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProgramEventRequest  $request
     * @param  \App\Models\ProgramEvent  $programEvent
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProgramEventRequest $request, ProgramEvent $programEvent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProgramEvent  $programEvent
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProgramEvent $programEvent)
    {
        //
    }
}
