<?php

namespace App\Repositories;


use App\DTOs\V1\User\Auth\SendOtpDto;
use App\Models\UserVerification;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Support\Str;

class UserVerificationRepository implements UserVerificationRepositoryInterface
{
    public function getByToken(string $token): ?UserVerification
    {
        return UserVerification::where("token", $token)->first();
    }

    public function create(SendOtpDto $dto): UserVerification
    {
        return UserVerification::create([
            "user_id"   => $dto->getUserId(),
            "phone"     => $dto->getPhone(),
            "otp"       => generateOtp(),
            "token"     => Str::random(64),
            "action"    => $dto->getAction(),
            "expired_at"=> now()->addMinutes(config("core.otp.expired", 1))
        ]);
    }

    public function clear($userId): void
    {
        UserVerification::where("user_id", $userId)->delete();
    }
}
