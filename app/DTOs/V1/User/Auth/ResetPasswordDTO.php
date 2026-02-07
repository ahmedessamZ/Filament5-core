<?php

namespace App\DTOs\V1\User\Auth;

use App\DTOs\Common\AbstractDTO;

class ResetPasswordDTO extends AbstractDTO
{
    protected ?string $passwordToken;
    protected ?string $password;

    final public function getPasswordToken(): ?string
    {
        return $this->passwordToken;
    }

    final public function getPassword(): ?string
    {
        return $this->password;
    }

    public function toArray(): array
    {
        return [
            'password_token' => $this->passwordToken,
            'password' => $this->password,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->passwordToken = $data['password_token'];
        $this->password = $data['password'];
        return true;
    }
}
