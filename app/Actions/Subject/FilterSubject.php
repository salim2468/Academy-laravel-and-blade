<?php

namespace App\Actions\Subject;

use App\Models\Subject;
use Illuminate\Support\Arr;

class FilterSubject
{
    protected $query;
    
    public function __construct(Subject $category) {
        $this->query = $category->query();
    }

    /**
     * @param  array  $params
     */
    public function execute(array $params = [])
    {   
        if ($id = Arr::pull($params, 'id')) {
            $this->query->where('id', $id);
        }
        if ($keyword = Arr::pull($params, 'keyword')) {
            $this->query->where('name','like', '%'.$keyword.'%');
        }
        return $this->query;
    }
}
