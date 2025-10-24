<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Subject;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Actions\Category\GetCategory;
use App\Actions\Category\CreateCategory;
use App\Actions\Category\UpdateCategory;
use App\Actions\Student\StudentSummary;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Student;

class CategoryController extends Controller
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
        $keyword = request('keyword','');
        $params['keyword'] = $keyword;

        $categories = $getCategory->execute($params, $sort ,$order)->with('subjects')->paginate($count);
        
        return view('admin.pages.categories.category_index',compact('categories','keyword','count','order'));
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
     * @param  \App\Http\Requests\StoreCategoryRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCategoryRequest $request, CreateCategory $createCategory)
    {
        try {
            $createCategory->execute($request->only('name'));
        } catch (Exception $e) {
            return redirect()->back()->with('errorMessage', $e->getMessage());
        }
        return redirect()->back()->with('sucessMessage', 'Created New Category Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCategoryRequest  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(
        UpdateCategoryRequest $request, 
        Category $category, 
        UpdateCategory $updateCategory
    )
    {
        $updateCategory->execute($category, $request->all());

        return redirect()->route('category.index')->with('sucessMessage', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('category.index')->with('sucessMessage', 'Category Deleted Successfully');
    }

    public function getUnselectedSubject($id) {
        $category = Category::with('subjects')->findOrFail($id);
        $existingSubjectIds = $category->subjects->pluck('id');
        $subjects = Subject::whereNotIn('id', $existingSubjectIds)->get();

        return response(['data' => $subjects]);
    }

    public function addSubject(Request $request, $categoryId){
        $category = Category::find($categoryId);
        $category->subjects()->attach($request->checkboxes,['class' => $request->class]);
        
        return redirect()->route('category.index')->with('sucessMessage', 'Added Successfully');
    }

    public function remove($sId, $cId) {
        $subject = Subject::find($sId);
        $subject->categories()->detach($cId);
        
        return redirect()->route('category.index')->with('sucessMessage', 'Removed Successfully');;
    }

    public function getCategoryStudentCounts(StudentSummary $studentSummary) {
        $studentCountByGrade = Student::all()->groupBy('grade')->map(function ($gropuedStudents, $grade) {
            return [
                'name' => $grade,
                'count' => $gropuedStudents->count()
            ];
        })->values()->toArray();

        $studentCountByCategory = Category::withCount('student')->get();

        $studentCountByFaculty = $studentSummary->execute('grade_faculty'); 

        return response(['data' => [
            'student_count_by_grade' => $studentCountByGrade,
            'student_count_by_category' => $studentCountByCategory,
            'student_count_by_faculty' => $studentCountByFaculty,
        ]]);
    }

}
