<?php

namespace App\Http\Controllers\Api\V1\User\Slider;

use App\Http\Controllers\Controller;
use App\Http\Resources\SliderResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\Slider\SliderService;
use Illuminate\Http\JsonResponse;
use Throwable;

class SliderController extends Controller
{
    public function __construct(private readonly SliderService $sliderService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function getSliders(): JsonResponse
    {
        try {
            $sliders = $this->sliderService->all();
            $resource = SliderResource::collection($sliders);

            return (new DataResponse(['ads' => $resource]))->toJson();
        } catch (Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse(__('failed to get packages')))->toJson();
        }
    }
}
