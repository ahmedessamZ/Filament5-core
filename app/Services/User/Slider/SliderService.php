<?php

namespace App\Services\User\Slider;

use App\Repositories\Interfaces\SliderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SliderService
{
    public function __construct(
        protected SliderRepositoryInterface $sliderRepository
    )
    {
    }

    public function all(): ?Collection
    {
        return $this->sliderRepository->all();
    }

}
