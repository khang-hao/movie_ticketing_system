<?php
namespace App\Strategies;

class QueryFilterPipeline
{
    /** @var QueryFilterStrategy[] */
    private array $filters;

    public function __construct(QueryFilterStrategy ...$filters)
    {
        $this->filters = $filters;
    }

    public function applyAll($query, array $filters): void
    {
        foreach ($this->filters as $filter) {
            $filter->applyTo($query, $filters);
        }
    }
}
