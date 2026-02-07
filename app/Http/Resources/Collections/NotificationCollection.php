<?php

namespace App\Http\Resources\Collections;

use App\Http\Resources\Common\PaginatedResourceCollection;
use App\Http\Resources\NotificationResource;

class NotificationCollection extends PaginatedResourceCollection
{
    public $collects = NotificationResource::class;
    protected $collectionName = "notifications";
}
