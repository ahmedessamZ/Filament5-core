<?php


use App\Http\Controllers\Api\V1\User\Auth\AuthenticationController;
use App\Http\Controllers\Api\V1\User\Auth\OtpController;
use App\Http\Controllers\Api\V1\User\Common\ConfigurationController;
use App\Http\Controllers\Api\V1\User\Common\DeviceTokenController;
use App\Http\Controllers\Api\V1\User\Common\InformationController;
use App\Http\Controllers\Api\V1\User\Common\NotificationController;
use App\Http\Controllers\Api\V1\User\Common\UploadController;
use App\Http\Controllers\Api\V1\User\Profile\ProfileController;
use App\Http\Controllers\Api\V1\User\Slider\SliderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {
    Route::group(['prefix' => 'configurations'], function () {
        Route::get('/', [ConfigurationController::class, 'getConfiguration']);
    });

    Route::group(['prefix' => 'device-token'], function () {
        Route::put('/', [DeviceTokenController::class, 'updateDeviceToken'])->middleware('auth:api');
    });

    Route::group(['prefix' => 'upload'], function () {
        Route::post('', UploadController::class)->middleware(["throttle:upload"]);
    });

    Route::group(['prefix' => 'auth', "middleware" => "throttle:auth"], function () {
        Route::post('/register', [AuthenticationController::class, 'register']);
        Route::post('/login', [AuthenticationController::class, 'login']);
        Route::post('/social-login', [AuthenticationController::class, 'socialLogin']);
        Route::post('/reset-password', [AuthenticationController::class, 'resetPassword']);
        Route::post('/send-otp', [OtpController::class, 'send']);
        Route::post('/verify-otp', [OtpController::class, 'verify']);
        Route::post('/logout', [AuthenticationController::class, 'logout']);
    });

    Route::group(['middleware' => ['auth:api', 'is_user_active']], function () {
        Route::group(['prefix' => 'profile'], function () {
            Route::get('/', [ProfileController::class, 'get']);
            Route::put('/', [ProfileController::class, 'update']);
            Route::put('/change-password', [ProfileController::class, 'changePassword']);
        });
    });

    Route::group(['prefix' => 'notifications', ['middleware' => ['auth:api']]], function () {
        Route::get('', [NotificationController::class, 'index']);
    });

    Route::get('/faq', [InformationController::class, 'getFaqs']);
    Route::get('/pages/{slug}', [InformationController::class, 'getPage']);
    Route::get('/ads', [SliderController::class, 'getSliders']);

    Route::delete('/delete-account', [ProfileController::class, 'deleteAccount'])->middleware(["auth:api"]);
});
