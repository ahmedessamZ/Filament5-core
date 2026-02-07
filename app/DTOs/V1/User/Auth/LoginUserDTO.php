<?php

namespace App\DTOs\V1\User\Auth;

use App\DTOs\Common\AbstractDTO;

class LoginUserDTO extends AbstractDTO
{
    protected ?string $phone;
    protected ?string $password;

    final public function getPhone(): ?string
    {
        return $this->phone;
    }

    final public function getPassword(): ?string
    {
        return $this->password;
    }

    public function toArray(): array
    {
        return [
            'phone' => $this->password,
            'password' => $this->password,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->phone = $data['phone'];
        $this->password = $data['password'];
        return true;
    }
}
