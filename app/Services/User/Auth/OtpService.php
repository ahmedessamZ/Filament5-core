<?php

namespace App\Services\User\Auth;

use App\DTOs\V1\User\Auth\SendOtpDto;
use App\DTOs\V1\User\Auth\VerifyOtpDto;
use App\Enum\OtpActions;
use App\Exception\InvalidOtpException;
use App\Exception\OtpExpiredException;
use App\Exception\OtpNotFoundException;
use App\Exception\SameOldPhoneException;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OtpService
{

    public function __construct(
        private UserVerificationRepositoryInterface $userVerificationRepository,
        private UserRepositoryInterface $userRepository
    )
    {
    }

    public function sendOtp(SendOtpDto $dto): ?string
    {
        $userId = auth("api")->id() ?? $this->userRepository->findByPhone($dto->getPhone())?->id;
        if (!$userId) {
            return null;
        }

        if ($dto->getAction() == OtpActions::CHANGE_PHONE->value && auth("api")->user()->full_phone == $dto->getPhone()) {
            throw new SameOldPhoneException();
        }

        $dto->setUserId($userId);
        $token = null;

        DB::transaction(function () use (&$token, $dto) {
            $this->userVerificationRepository->clear($dto->getUserId());
            $token = $this->userVerificationRepository->create($dto)->token;
        });

        return $token;
    }

    public function verifyOtp(VerifyOtpDto $dto)
    {
        $token = $this->userVerificationRepository->getByToken($dto->getVerificationToken());
        if (!$token) {
            throw new OtpNotFoundException();
        }

        if ($token->isExpired()) {
            throw new OtpExpiredException();
        }

        if($token->otp != $dto->getCode()){
            throw new InvalidOtpException();
        }

        $action = $token->action;
        $response = null;
        DB::transaction(function () use ($action, $token, &$response) {

            switch ($action) {
                case OtpActions::VERIFY_PHONE->value:
                    $this->userRepository->verifyPhone($token->user_id);
                    $response = $token->user;
                    break;
                case OtpActions::CHANGE_PHONE->value:
                    $this->userRepository->changePhone($token->user,$token->phone);
                    $this->userRepository->verifyPhone($token->user_id);
                    $response = $token->user;
                    break;
                case OtpActions::RESET_PASSWORD->value:
                    $this->userRepository->verifyPhone($token->user_id);
                    $response = $this->userRepository->CreatePasswordToken($token->user_id);
                    break;
            }
            $this->userVerificationRepository->clear($token->user_id);
        });

        return [$response,$action];
    }
}
