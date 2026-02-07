<?php

namespace App\Repositories\Interfaces;

use App\DTOs\V1\User\Auth\SendOtpDto;
use App\Models\Transaction;
use App\Models\UserVerification;

interface TransactionRepositoryInterface
{
    public function create($data): Transaction;
    public function findByMerchantReference($merchantReference): ?Transaction;
    public function makePaid($id): ?Transaction;
    public function makeFailed($id): ?Transaction;
}
