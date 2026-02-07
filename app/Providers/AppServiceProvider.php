<?php

namespace App\Providers;

use App\Classes\Payment\DTOs\MyFatoorah\PaymentDTO;
use App\Classes\Payment\Payment;
use App\Classes\Payment\PaymentInterface;
use App\Helpers\CustomLogger;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('global', function (Request $request) {
            return Limit::perMinute(1000);
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10);
        });

        RateLimiter::for('upload', function (Request $request) {
            return Limit::perMinute(10);
        });

        $this->app->singleton('custom.logger', function ($app) {
            return new CustomLogger();
        });

        $this->app->bind(PaymentInterface::class, function () {
            $dto = (new PaymentDTO([]))->setMyFatoorahAsGateway();
            return Payment::create($dto);
        });
    }
}
