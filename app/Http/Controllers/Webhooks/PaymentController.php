<?php

namespace App\Http\Controllers\Webhooks;

use App\DTOs\Webhooks\MyFatoorahWebhookDTO;
use App\Http\Controllers\Controller;
use App\Services\User\Subscription\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService
    )
    {}

    public function myfatoorah(Request $request)
    {
        $dto = new MyFatoorahWebhookDTO($request->all());
        return $this->subscriptionService->handleCallbackPayment($dto);
    }
}
