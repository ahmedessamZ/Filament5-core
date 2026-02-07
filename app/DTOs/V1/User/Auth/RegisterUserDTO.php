<?php

namespace App\DTOs\V1\User\Auth;

use App\DTOs\Common\AbstractDTO;

class RegisterUserDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $phone;
    protected ?string $password;

    final public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    final public function getLastName(): ?string
    {
        return $this->last_name;
    }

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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->password,
            'password' => $this->password,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->first_name = $data['first_name'];
        $this->last_name = $data['last_name'];
        $this->phone = $data['phone'];
        $this->password = $data['password'];
        return true;
    }
}
