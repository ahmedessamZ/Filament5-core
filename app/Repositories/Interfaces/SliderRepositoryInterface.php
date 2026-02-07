<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface SliderRepositoryInterface
{
    public function all(): ?Collection;

}
