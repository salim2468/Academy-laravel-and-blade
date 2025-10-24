<?php

namespace App\Actions\Category;

use App\Models\Category;
use Illuminate\Support\Arr;

class FilterCategory
{
    protected $query;
    
    public function __construct(Category $category) {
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
