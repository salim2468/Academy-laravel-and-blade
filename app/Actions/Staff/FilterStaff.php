<?php

namespace App\Actions\Staff;

use App\Models\Staff;
use Illuminate\Support\Arr;

class FilterStaff
{
    protected $query;
    
    public function __construct(Staff $staff) {
        $this->query = $staff->query();
    }
    
    public function execute(array $params = [])
    {   
        if ($id = Arr::pull($params, 'id')) {
            $this->query->where('id', $id);
        }

        if ($subject = Arr::pull($params, 'subject')) {
            $this->query->where('subject_id', $subject);
        }
        
        if ($jobRole = Arr::pull($params, 'job_role')) {
            $this->query->where('job_role', $jobRole);
        }

        if($keyword = Arr::pull($params, 'keyword')) {
            $this->query->where(function ($query) use ($keyword){
                $query
                ->where('full_name','like',"%$keyword%")
                ->orWhere('job_role','like',"%$keyword%")
                ->orWhere('years_of_experience','like',"%$keyword%")
                ->orWhereHas('subject', function ($query) use ($keyword) {
                    $query->where('name', 'like', "%$keyword%");
                });
            });
        }    
        return $this->query;
    }
}
