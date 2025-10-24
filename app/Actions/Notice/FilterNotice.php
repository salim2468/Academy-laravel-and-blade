<?php

namespace App\Actions\Notice;

use App\Models\Notice;
use Illuminate\Support\Arr;

class FilterNotice
{
    protected $query;
    
    public function __construct(Notice $category) {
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
