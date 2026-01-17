<?php

namespace App\Http\Filters\V1;

use GuzzleHttp\Psr7\Request;
use Illuminate\Contracts\Database\Eloquent\Builder;

abstract class QueryFilter
{
    protected $builder;

    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function filter($arr)
    {

        foreach ($arr as $key => $value) {
            if (method_exists($this, $key)) {
                $this->$key($value);
            }
        }

        return $this->builder;
    }

    public function apply(Builder $builder)
    {
        $this->builder = $builder;
        $this->request = request();

        foreach ($this->request->query() as $key => $value) {
            if (method_exists($this, $key)) {
                $this->$key($value);
            }
        }

        return $builder;

    }
}
