<?php

namespace App\Actions\ProgramEvent;

use App\Models\ProgramEvent;
use Illuminate\Support\Arr;

class FilterProgramEvent
{
    protected $query;
    
    public function __construct(ProgramEvent $programEvent) {
        $this->query = $programEvent->query();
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
            $this->query->where('title','like', '%'.$keyword.'%');
        }
        
        return $this->query;
    }
}
