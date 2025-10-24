<?php

namespace App\Http\Controllers\Website;

use App\Actions\ProgramEvent\GetProgramEvent;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\ProgramEvent;

class WebsiteController extends Controller
{
    public function index() {
        return view('website.pages.index');
    }

    public function course() {
        $categories = Category::with('subjects')->get();
        return view('website.pages.course')->with(['categories'=>$categories]);
    }

    public function about() {
        return view('website.pages.about');
    }

    public function contact() {
        return view('website.pages.contact');
    }

    public function event(GetProgramEvent $getProgramEvent) {
        $events = $getProgramEvent->execute()->paginate(10);
        return view('website.pages.event')->with(['events'=>$events]);
    }
    public function eventShow(ProgramEvent $event) {
        return view('website.pages.event_detail')->with(['event'=>$event]);
    }
}