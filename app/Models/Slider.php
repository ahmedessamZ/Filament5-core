<?php

namespace App\Models;

use App\Enum\StatusEnum;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Slider extends Base implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $fillable = ['title_en', 'title_ar', 'restaurant_id', 'status'];
    protected $appends = ['title'];
    protected $casts = ['status'        => 'boolean'];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', StatusEnum::ACTIVE->value);
        $query->where(function ($q) {
            $q->whereNull('restaurant_id')
            ->orWhereHas('restaurant', function ($q) {
                $q->where('status', StatusEnum::ACTIVE->value);
            });
        });
    }

    public function getTitleAttribute()
    {
        return getLocalizedKey($this,'title');
    }
}
