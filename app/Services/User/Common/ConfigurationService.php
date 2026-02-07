<?php

namespace App\Services\User\Common;

use App\DTOs\V1\User\Common\GetConfigurationDTO;
use App\Enum\PlatformTypes;

class ConfigurationService
{
    final public function getConfiguration(GetConfigurationDTO $dto): array
    {
        return cacheRemember('configuration-'.$dto->getPlatform().'-'.$dto->getVersion().'-'.app()->getLocale(), function () use ($dto) {
            $version =  config('core.minimum_version');

            if ($dto->getPlatform() == PlatformTypes::IOS->value) {
                $version = settings('user_ios_min_version',$version) ;
            }

            if ($dto->getPlatform() == PlatformTypes::ANDROID->value) {
                $version = settings('user_android_min_version',$version);
            }

            $has_update = $version > $dto->getVersion();
            $min_version = $version;

            return [
                'force_update' => [
                    'min_version' => $min_version,
                    'has_update' => $has_update,
                ],
                'contact_info' => [
                    'whatsapp_phone' =>  settings('contact_us_whatsapp_number'),
                ],
                'packages_more_info' => array_map(fn($item) => __($item) , config('core.packages_more_info')),
                'currency' => [
                    "name"  => __(config('core.currency.name'))
                ],
                'country_config' => config('core.country_config'),
                'login_options' => config('core.login_options'),
            ];
        });
    }
}
