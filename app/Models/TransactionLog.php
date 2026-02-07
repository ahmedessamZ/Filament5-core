<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'status'          => 'boolean',
        'request_payload' => 'array',
        'response_payload'=> 'array',
    ];
}
