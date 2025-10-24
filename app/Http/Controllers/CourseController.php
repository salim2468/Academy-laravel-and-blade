<?php

namespace App\Http\Controllers;

use App\Actions\Category\GetCategory;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetCategory $getCategory)
    {
        $order = request()->input('order', 'ASC');
        $sort = request()->input('sort', 'id');
        $count = request()->input('count', 50);

        $params['keyword'] = request('keyword');
        $categories = $getCategory->execute($params, $sort ,$order)->with('subjects')->get();
        return view('admin.pages.courses.course_index',compact('categories'));
    }
}
