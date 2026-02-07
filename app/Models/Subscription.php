<?php

namespace App\Models;

use App\Enum\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $guarded = [];

    protected $casts = [
        "start_date"        => "date",
        "end_date"          => "date",
        "start_orders_date" => "date"
    ];


    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->whereDate("start_date", "<=", now())->whereDate("end_date", ">=", now());
    }

    public function scopeExpired($query)
    {
        return $query->whereDate("end_date", "<", now());
    }

    public function scopePending($query)
    {
        return $query->whereDate("start_date", ">", now());
    }

    public function scopeActiveOrUpcoming($query)
    {
        return $query->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereDate("start_date", "<=", now())->whereDate("end_date", ">=", now());
                });
                $query->orWhereDate("start_date", ">", now());
            });
    }

    public function isActive()
    {
        return $this->start_date->isSameDay(now())
            || $this->end_date->isSameDay(now())
            || ($this->start_date->isBefore(now()) && $this->end_date->isAfter(now()));
    }

    public function isExpired()
    {
        return $this->end_date->isBefore(now());
    }

    public function isPending()
    {
        return $this->start_date->isAfter(now());
    }

    public function package()
    {
        return $this->belongsTo(Package::class)->withTrashed();
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function nextOrder()
    {
        return $this->hasOne(Order::class)->nextOrder();
    }
}
