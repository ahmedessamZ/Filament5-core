<?php

namespace App\Services\User\Auth;

use App\DTOs\V1\User\Auth\LoginSocialDTO;
use App\DTOs\V1\User\Auth\LoginUserDTO;
use App\DTOs\V1\User\Auth\RegisterUserDTO;
use App\DTOs\V1\User\Auth\ResetPasswordDTO;
use App\DTOs\V1\User\Profile\UpdatePasswordDTO;
use App\DTOs\V1\User\Profile\UpdateProfileDTO;
use App\Enum\MediaTypes;
use App\Exception\CannotResetPasswordException;
use App\Exception\CannotUseOldPasswordException;
use App\Exception\DifferentSocialMethodException;
use App\Exception\InvalidCredentialsException;
use App\Exception\UserSuspendedException;
use App\Exception\WrongPasswordException;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\User\Common\UploadFileService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function __construct(protected UserRepositoryInterface $userRepository, protected UploadFileService $uploadFileService)
    {
    }

    public function registerUser(RegisterUserDTO $dto)
    {
        return $this->userRepository->create($dto);
    }

    public function loginUser(LoginUserDTO $dto)
    {
        $user = $this->userRepository->findByPhone($dto->getPhone());

        if (!$user || !Hash::check($dto->getPassword(), $user->password)) {
            throw new InvalidCredentialsException();
        }

        if ($user->isSuspended()) {
            throw new UserSuspendedException();
        }

        return $user;
    }

    public function resetPasswordUser(ResetPasswordDTO $dto)
    {
        $passwordResetToken = $this->userRepository->getPasswordResetToken($dto->getPasswordToken());

        if (!$passwordResetToken) {
            throw new CannotResetPasswordException();
        }

        $user = $this->userRepository->findById($passwordResetToken->user_id);

        if (!$user) {
            throw new CannotResetPasswordException();
        }

        $checkOldPassword = $this->userRepository->checkOldPassword($user->password, $dto->getPassword());

        if ($checkOldPassword) {
            throw new CannotUseOldPasswordException();
        }
        DB::transaction(function () use ($user, $dto, $passwordResetToken) {
            $this->userRepository->resetPassword($user, $dto->getPassword());
            $this->userRepository->deletePasswordResetToken($passwordResetToken->token);
        });

        return $user;
    }

    public function changePassword(UpdatePasswordDTO $dto)
    {
        $user = auth('api')->user();

        if (!Hash::check($dto->getOldPassword(), $user->password)) {
            throw new WrongPasswordException();
        }

        if ($this->userRepository->checkOldPassword($user->password, $dto->getPassword())){
            throw new CannotUseOldPasswordException();
        }

        return $this->userRepository->resetPassword($user, $dto->getPassword());
    }

    public function generateToken(User $user): string
    {
        return $user->createToken('auth_token')->plainTextToken;
    }

    public function getProfile(): Authenticatable
    {
        return auth('api')->user()
                    ->load(["activeSubscription.package", "activeSubscription.plan", "activeSubscription.nextOrder"]);
    }

    public function updateProfile(UpdateProfileDTO $dto)
    {
        $user = $this->userRepository->updateProfile($dto, auth('api')->id());
        try {
            if ($dto->getImage()) {
                $this->uploadFileService->addMedia($user, $dto->getImage(), MediaTypes::PROFILE_PICTURE->value);
            }
        } catch (\Exception $e) {

            Log::error('failed to upload image  with error: ' . $e->getMessage());

        }
        return $user;


    }

    public function logoutUser()
    {
        auth("api")->user()->currentAccessToken()->delete();
    }

    public function deleteUser()
    {
        auth("api")->user()->delete();
    }


    public function socialLogin(LoginSocialDTO $dto)
    {
        $user = $this->userRepository->getBySocialId($dto);
        if (!$user) {
            return $this->userRepository->createUserSocial($dto);
        }
        if ($user->isSuspended()) {
            throw new UserSuspendedException();
        }
        if ($user->social_type == $dto->getSocialType()) {
            return $user;
        }
        throw new DifferentSocialMethodException();
    }

    public function getNotifications()
    {
        $user = auth('api')->user();
        $notifications = $user->notifications()->latest()->paginate();
        $user->unreadNotifications()->update(['read_at' => now()]);
        return $notifications;
    }

    public function getActiveAndHasDeviceTokenUsers(int $chunk,$callback)
    {
        return $this->userRepository->getActiveAndHasDeviceTokenUsers($chunk,$callback);
    }

}
