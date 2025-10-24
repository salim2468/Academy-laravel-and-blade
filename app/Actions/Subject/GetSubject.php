<?php

namespace App\Actions\Subject;

class GetSubject
{
    protected $filter;
    
    public function __construct(FilterSubject $filter) {
        $this->filter = $filter;
    }

    /**
     * @param  array  $parms
     * @param  string  $sort
     * @param  string  $order
     */
    public function execute(array $params = [], $sort= "id", $order = "ASC")
    {   
        $query = $this->filter->execute($params);
        $query->orderBy($sort, $order);

        return $query;
    }
}
