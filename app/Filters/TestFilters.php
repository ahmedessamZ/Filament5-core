<?php

namespace App\Filters;

use App\Base\Filters\AbstractFilters;
use App\Filters\Pipelines\FilterPipeline;
use App\Filters\Pipelines\IncludePipeline;
use App\Filters\Pipelines\SearchPipeline;
use App\Filters\Pipelines\SortPipeline;

class TestFilters extends AbstractFilters
{
    protected function getPipelines(): array
    {
        return [];
    }

}
