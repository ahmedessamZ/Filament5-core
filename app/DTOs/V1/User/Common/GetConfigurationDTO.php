<?php

namespace App\DTOs\V1\User\Common;

use App\DTOs\Common\AbstractDTO;
use Illuminate\Support\Str;

class GetConfigurationDTO extends AbstractDTO
{
    protected ?string $platform;
    protected ?string $version;

    final public function getPlatform(): ?string
    {
        return $this->platform ? Str::lower($this->platform) : null;
    }

    /**
     * @return string|null
     */
    final public function getVersion(): ?string
    {
        return $this->version;
    }


    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'platform' => $this->platform,
            'version' => $this->version,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->platform = $data['platform'];
        $this->version = $data['version'];
        return true;
    }
}
