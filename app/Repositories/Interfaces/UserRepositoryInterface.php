<?php

namespace App\Repositories\Interfaces;

use App\DTOs\V1\User\Auth\LoginSocialDTO;
use App\DTOs\V1\User\Profile\UpdateProfileDTO;
use App\Models\User;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function create($dto);

    public function verifyPhone($userId);

    public function findByPhone(string $userPhone);

    public function updateProfile(UpdateProfileDTO $dto, $id);

    public function findById($userId);

    public function CreatePasswordToken($userId);

    public function getPasswordResetToken($passwordResetToken);

    public function deletePasswordResetToken($passwordResetToken);

    public function checkOldPassword($oldPassword, $newPassword): bool;

    public function resetPassword($user, $newPassword);

    public function changePhone($user, $newPhone);

    public function getBySocialId(LoginSocialDTO $dto): ?User;

    public function createUserSocial(LoginSocialDTO $dto): ?User;

    public function getUsersWithSubscriptionEndingToday(): \Illuminate\Database\Eloquent\Collection;
    public function getUsersWithSubscriptionExpiringInFourDays():\Illuminate\Database\Eloquent\Collection;

    public function getActiveAndHasDeviceTokenUsers(int $chunk,$callback);

}
