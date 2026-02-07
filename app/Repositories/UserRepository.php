<?php

namespace App\Repositories;

use App\DTOs\V1\User\Auth\LoginSocialDTO;
use App\DTOs\V1\User\Profile\UpdateProfileDTO;
use App\Enum\UserStatus;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserRepository implements UserRepositoryInterface
{
    public function create($dto)
    {
        $phone_parts = explode('-', $dto->getPhone());

        return User::query()->create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'phone_code' => $phone_parts[0],
            'phone' => $phone_parts[1],
            'password' => Hash::make($dto->getPassword()),
            'status' => UserStatus::ACTIVE->value
        ]);
    }

    public function verifyPhone($userId)
    {
        return User::find($userId)->update([
            "phone_verified_at" => now()
        ]);
    }

    public function updateProfile(UpdateProfileDTO $dto, $id)
    {
        $data = array_filter([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
        ]);

        $user = User::find($id);

        if (!$user->is_completed) {
            $phone_parts = explode('-', $dto->getPhone());
            $data['phone_code'] = $phone_parts[0];
            $data['phone'] = $phone_parts[1];
        }

        $user->update($data);
        return $user->refresh();
    }

    public function findByPhone(string $userPhone)
    {
        $phoneParts = explode("-", $userPhone);
        return User::where("phone_code", $phoneParts[0])->where("phone", $phoneParts[1])->first();
    }


    public function findById($userId)
    {
        return User::where("id", $userId)->first();
    }

    public function CreatePasswordToken($userId)
    {
        $token = Str::random(64);
        DB::table('password_reset_tokens')
            ->insert([
                'token' => $token,
                'user_id' => $userId,
                'created_at' => now()
            ]);
        return $token;
    }

    public function getPasswordResetToken($passwordResetToken)
    {
        return DB::table('password_reset_tokens')
            ->where('token', $passwordResetToken)
            ->first();
    }

    public function deletePasswordResetToken($passwordResetToken)
    {
        DB::table('password_reset_tokens')
            ->where('token', $passwordResetToken)
            ->delete();
    }

    public function checkOldPassword($oldPassword, $newPassword): bool
    {
        return Hash::check($newPassword, $oldPassword);
    }

    public function resetPassword($user, $newPassword)
    {
        return $user->update([
            'password' => Hash::make($newPassword)
        ]);
    }

    public function changePhone($user, $newPhone)
    {
        $phone_parts = explode('-', $newPhone);
        return $user->update([
            'phone_code' => $phone_parts[0],
            'phone' => $phone_parts[1],
        ]);

    }

    public function getBySocialId($dto): ?User
    {
        return User::where('social_id', $dto->getSocialId())->first();
    }

    public function createUserSocial(LoginSocialDTO $dto): ?User
    {
        return User::query()->create(
            [
                'social_id' => $dto->getSocialId(),
                'social_type' => $dto->getSocialType(),
                'email' => $dto->getEmail()
            ]);
    }

    public function getUsersWithSubscriptionExpiringInFourDays(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereHas('activeSubscription', function ($query) {
            $query->whereDate('end_date', now()->addDays(4)->toDateString());
        })->get();
    }

    public function getUsersWithSubscriptionEndingToday(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereHas('activeSubscription', function ($query) {
            $query->whereDate('end_date', now()->toDateString());
        })->get();
    }

    public function getActiveAndHasDeviceTokenUsers(int $chunk, $callback)
    {
        $users= User::where('status', UserStatus::ACTIVE->value)
            ->whereHas('tokens', function ($query) {
                $query->whereNotNull('device_token');
            })
            ->with(['tokens' => function ($query) {
                $query->whereNotNull('device_token');
            }])
            ->chunk($chunk, $callback);
        return $users;

    }

}
