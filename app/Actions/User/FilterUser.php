<?php

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Arr;

class FilterUser
{
    protected $query;

    public function __construct(User $user) {
        $this->query = $user->query();
    }
    /**
     * @param  array $params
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
