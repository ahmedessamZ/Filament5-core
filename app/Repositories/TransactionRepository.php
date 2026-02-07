<?php

namespace App\Repositories;


use App\DTOs\V1\User\Auth\SendOtpDto;
use App\Enum\TransactionStatus;
use App\Models\Transaction;
use App\Models\UserVerification;
use App\Repositories\Interfaces\TransactionRepositoryInterface;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create($data) : Transaction
    {
        return Transaction::create($data);
    }
    public function findByMerchantReference($merchantReference): ?Transaction
    {
        return Transaction::where("merchant_reference", $merchantReference)->latest()->first();
    }
    public function makePaid($id): ?Transaction
    {
        $transaction = Transaction::whereIn("status", [TransactionStatus::PENDING->value, TransactionStatus::FAILED->value, TransactionStatus::CANCELLED->value])->where("id", $id)->first();
        if (!$transaction) {
            return null;
        }
        DB::transaction(function () use ($transaction) {
            $transaction->update(["status" => TransactionStatus::PAID->value, "paid_at" => now()]);
            $this->resetOldTransaction($transaction->user_id);
        });
        return $transaction->refresh();
    }

    private function resetOldTransaction($userId)
    {
        Transaction::where("status", TransactionStatus::PENDING->value)->where("user_id", $userId)->update([
            "status"    => TransactionStatus::CANCELLED->value,
        ]);
    }

    public function makeFailed($id): ?Transaction
    {
        $transaction = Transaction::where("status", TransactionStatus::PENDING->value)->where("id", $id)->first();
        if (!$transaction) {
            return null;
        }
        DB::transaction(function () use ($transaction) {
            $transaction->update(["status" => TransactionStatus::FAILED->value]);
            $this->resetOldTransaction($transaction->user_id);
        });
        return $transaction->refresh();
    }
}
