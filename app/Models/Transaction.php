<?php

namespace App\Models;

use App\Enum\TransactionStatus;
use App\Helpers\Traits\LogsActivityHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory, LogsActivityHelper;

    protected $guarded = [];

    protected $casts = [
        "paid_at"   => "datetime"
    ];

    public function isPending()
    {
        return $this->status == TransactionStatus::PENDING->value;
    }

    public function isPaid()
    {
        return $this->status == TransactionStatus::PAID->value;
    }
}
