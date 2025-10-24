<?php

namespace App\Actions\Routine;

use App\Models\Routine;
use Illuminate\Support\Arr;

class FilterRoutine
{
    protected $query;
    
    public function __construct(Routine $category) {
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

        if ($category = Arr::pull($params, 'category_id')) {
            $this->query->where('category_id', $category);
        }
        
        if ($day = Arr::pull($params, 'day')) {
            $this->query->where('day', $day);
        }

        if($shift = Arr::pull($params, 'shift')) {
            $this->query->where('shift', $shift);
        }    
        return $this->query;
    }
}
