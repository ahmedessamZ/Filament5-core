<?php

namespace App\Http\Controllers\Api\V1\User\Common;


use App\DTOs\V1\User\Common\GetConfigurationDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\Common\ConfigurationRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\Common\ConfigurationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ConfigurationController extends controller
{
    public function __construct(private ConfigurationService $configurationService)
    {
    }

    public function getConfiguration(ConfigurationRequest $configurationRequest): JsonResponse
    {
        try {
            $dto = new GetConfigurationDTO([
                'platform' => request()->header('Platform'),
                'version' => request()->header('Version')
            ]);

            $data = $this->configurationService->getConfiguration($dto);

            return (new DataResponse($data))->toJson();
        } catch (\Throwable $exception) {
            app('custom.logger')->error(__METHOD__, $exception);
            return (new ErrorResponse( __('something_went_wrong') ))->toJson();
        }
    }
}
