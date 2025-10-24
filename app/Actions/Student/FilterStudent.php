<?php

namespace App\Actions\Student;

use App\Models\Student;
use Illuminate\Support\Arr;

class FilterStudent {

    protected $query;
    public function __construct(Student $student) {
        $this->query = $student->query();
    }

    /**
     * @param  array  $params
     */
    public function execute(array $params=[]){
        if($id = Arr::pull($params, 'id')){
            $this->query->where('id',$id);
        }
        if($grade = Arr::pull($params, 'grade')){
            $this->query->where('grade',$grade);
        }
        if($faculty = Arr::pull($params, 'faculty')){
            $this->query->where('faculty',$faculty);
        }
        if($category = Arr::pull($params, 'category_id')){
            $this->query->where('category_id',$category);
        }
        if($batch = Arr::pull($params, 'batch', date('Y'))){
            $this->query->where('batch',$batch);
        }
        if($keyword = Arr::pull($params, 'keyword')){
            $this->query->where(function ($query) use ($keyword){
                $query
                ->where('fullName','like',"%$keyword%")
                ->orWhere('temporaryAddress','like',"%$keyword%")
                ->orWhere('permanentAddress','like',"%$keyword%")
                ->orWhere('mobileNumber','like',"%$keyword%")
                ->orWhere('faculty','like',"%$keyword%")
                ->orWhere('shift','like',"%$keyword%");
            });
        }
        return $this->query;

    }
}