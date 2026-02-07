<?php

namespace App\Repositories;

use App\Enum\StatusEnum;
use App\Models\Faq;
use App\Models\StaticPage;
use App\Repositories\Interfaces\InformationRepositoryInterface;

;

class InformationRepository implements InformationRepositoryInterface
{

    public function getFaqs()
    {
        return Faq::query()->active()->get();
    }
    public function getPageBySlug(string $slug)
    {
        return StaticPage::where('slug', $slug)->active()->first();

    }
}
