<?php

namespace App\Repositories\Interfaces;

use App\DTOs\V1\User\Auth\SendOtpDto;
use App\Models\UserVerification;

interface UserVerificationRepositoryInterface
{
    public function getByToken(string $token): ?UserVerification;
    public function create(SendOtpDto $dto): UserVerification;
    public function clear($userId): void;
}
