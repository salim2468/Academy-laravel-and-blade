<?php

namespace App\Actions\Student;

use App\Models\Student;
use App\Models\Category;

class StudentSummary
{

    protected $student;
    public function __construct(Student $student)
    {
        $this->student = $student->all();
    }

    /**
     * @param  string  $option
     */
    public function execute(string $option)
    {

        if ($option == 'category') {

            $categoryMapping = Category::all()->pluck('name', 'id');
            
            // Group by batch, no column batch so shift placed temporary
            return $this->student->groupBy('shift') 
                ->map(function ($gropupedStudentsByBatch, $shift) use ($categoryMapping) {
                    return $gropupedStudentsByBatch->groupBy('category_id') // Group by category within each batch
                        ->map(function ($groupedStudentsByCategory, $categoryId) use ($categoryMapping) {
                            return [
                                'name' => $categoryMapping[$categoryId] ?? 'Unknown',
                                'count' => $groupedStudentsByCategory->count(),
                            ];
                        })
                        ->values()
                        ->toArray();
                })
                ->toArray();
        } else if ($option === 'faculty') {
            return $this->student->groupBy('shift') // Group by batch
                ->map(function ($gropupedStudentsByBatch, $shift) {
                    return $gropupedStudentsByBatch->groupBy('faculty') // Group by category within each batch
                        ->map(function ($groupedStudentsByFaculty, $faculty) {
                            return [
                                'name' => $faculty,
                                'count' => $groupedStudentsByFaculty->count(),
                            ];
                        })
                        ->values()
                        ->toArray();
                })
                ->toArray();
        } else if ($option === 'grade') {
            return $this->student->groupBy('shift') // Group by batch
                ->map(function ($gropupedStudentsByBatch, $shift) {
                    return $gropupedStudentsByBatch->groupBy('grade') // Group by category within each batch
                        ->map(function ($gropupedStudentsByGrade, $grade) {
                            return [
                                'name' => $grade,
                                'count' => $gropupedStudentsByGrade->count(),
                            ];
                        })
                        ->values()
                        ->toArray();
                })
                ->toArray();
        } else if ($option === 'grade_faculty') {
            return $this->student->groupBy('grade')->map(function ($gropuedStudents, $faculty) {
                return $gropuedStudents->groupBy('faculty')->map(function ($gropuedStudent, $faculty){
                    return [
                        'name' => $faculty,
                        'count' => $gropuedStudent->count()
                    ];            
                })->values()->toArray();
            })->toArray();
        }
        return [];
    }
}
