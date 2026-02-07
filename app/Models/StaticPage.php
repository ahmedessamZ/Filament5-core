<?php

namespace App\Models;

use App\Enum\StatusEnum;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    protected $fillable = [
        "title_en", "title_ar", "body_en", "body_ar", "activation"
    ];

    protected $appends = [
        'title', 'content'
    ];



    public function scopeActive($query)
    {
        return $query->where("activation", StatusEnum::ACTIVE->value);
    }

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"title_$locale"} ?? $this->title_en;
    }

    public function getContentAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"body_$locale"} ?? $this->body_en;
    }
}
