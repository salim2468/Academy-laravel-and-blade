<?php

namespace App\Actions\Student;

class GetStudent {

    protected $filter;
    public function __construct(FilterStudent $filter) {
        $this->filter = $filter;
    }

    /**
     * @param  array  $parms
     * @param  string  $sort
     * @param  string  $order
     */
    public function execute(array $params=[], $sort = 'id', $order = 'desc'){
        $query = $this->filter->execute($params);
        $query->orderBy($sort, $order);
        return $query;
    }
}