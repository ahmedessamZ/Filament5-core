<?php

namespace App\DTOs\V1\User\Auth;

use App\DTOs\Common\AbstractDTO;

class LoginSocialDTO extends AbstractDTO
{
    protected ?string $social_id;
    protected ?string $social_type;
    protected ?string $email;



    final public function getSocialType(): ?string
    {
        return $this->social_type;
    }

    final public function getSocialId(): ?string
    {
        return $this->social_id;
    }

    final public function getEmail(): ?string
    {
        return $this->email;
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'social_type' => $this->social_type,
            'social_id' => $this->social_id,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->email = getIfSet($data,'email');
        $this->social_id = $data['social_id'];
        $this->social_type = $data['social_type'];
        return true;
    }
}
