<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\V1\User\Auth\LoginSocialDTO;
use App\DTOs\V1\User\Auth\LoginUserDTO;
use App\DTOs\V1\User\Auth\LogoutUserDTO;
use App\DTOs\V1\User\Auth\RegisterUserDTO;
use App\DTOs\V1\User\Auth\ResetPasswordDTO;
use App\Exception\CannotResetPasswordException;
use App\Exception\CannotUseOldPasswordException;
use App\Exception\CustomException;
use App\Exception\DifferentSocialMethodException;
use App\Exception\InvalidCredentialsException;
use App\Exception\UserSuspendedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\Auth\LoginRequest;
use App\Http\Requests\V1\User\Auth\LogoutRequest;
use App\Http\Requests\V1\User\Auth\RegisterRequest;
use App\Http\Requests\V1\User\Auth\ResetPasswordRequest;
use App\Http\Requests\V1\User\Auth\SocialLoginRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\Auth\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthenticationController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $dto = new RegisterUserDTO($request->validated());

            $user = $this->userService->registerUser($dto);
            $token = $this->userService->generateToken($user);
            $resource = new UserResource($user, $token);

            return (new DataResponse($resource))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $dto = new LoginUserDTO($request->validated());

            $loggedUser = $this->userService->loginUser($dto);
            $token = $this->userService->generateToken($loggedUser);
            $resource = new UserResource($loggedUser, $token);

            return (new DataResponse($resource))->toJson();
        } catch (CustomException $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse($exception->getMessage(), [], Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $dto = new ResetPasswordDTO($request->validated());

            $user = $this->userService->resetPasswordUser($dto);

            $resource = new UserResource($user);

            return (new DataResponse($resource))->toJson();
        } catch (CustomException $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse($exception->getMessage(), [], Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

    public function logout(LogoutRequest $request): JsonResponse
    {
        try {
            $this->userService->logoutUser();
            return (new DataResponse(null, __('logged_out_successfully')))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

    public function socialLogin(SocialLoginRequest $request): JsonResponse
    {
        try {
            $dto = new LoginSocialDTO($request->all());
            $user = $this->userService->socialLogin($dto);
            $token = $this->userService->generateToken($user);
            $resource = new UserResource($user, $token);

            return (new DataResponse($resource))->toJson();
        } catch (CustomException $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse($exception->getMessage(), [], Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('something_went_wrong')))->toJson();
        }
    }

}
