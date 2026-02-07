<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\V1\User\Auth\SendOtpDto;
use App\DTOs\V1\User\Auth\VerifyOtpDto;
use App\Exception\CustomException;
use App\Exception\InvalidOtpException;
use App\Enum\OtpActions;
use App\Exception\OtpExpiredException;
use App\Exception\OtpNotFoundException;
use App\Exception\SameOldPhoneException;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\Auth\SendOtpRequest;
use App\Http\Requests\V1\User\Auth\VerifyOtpRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\Auth\OtpService;
use App\Services\User\Auth\UserService;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class OtpController extends Controller
{
    public function __construct(private OtpService $otpService, private UserService $userService)
    {

    }

    public function send(SendOtpRequest $sendOtpRequest)
    {
        try {
            $dto = new SendOtpDto($sendOtpRequest->validated());
            $token = $this->otpService->sendOtp($dto);
            return (new DataResponse(["verification_token" => $token]))->toJson();
        } catch (SameOldPhoneException $exception) {
            app('custom.logger')->error(__CLASS__ . "|" . __METHOD__, $exception);
            return (new ErrorResponse($exception->getMessage(), [], Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Exception $exception) {
            app('custom.logger')->error(__CLASS__ . "|" . __METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

    public function verify(VerifyOtpRequest $verifyOtpRequest)
    {
        try {
            $dto = new VerifyOtpDto($verifyOtpRequest->validated());

            [$result, $action] = $this->otpService->verifyOtp($dto);

            if ($action == OtpActions::RESET_PASSWORD->value) {
                return (new DataResponse(["password_token" => $result]))->toJson();
            }
            $token = $this->userService->generateToken($result);
            return (new DataResponse(new UserResource($result, $token)))->toJson();

        } catch (CustomException $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse($exception->getMessage(), [], Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Exception $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }
}
