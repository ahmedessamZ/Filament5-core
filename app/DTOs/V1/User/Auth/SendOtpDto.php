<?php

namespace App\DTOs\V1\User\Auth;

use App\DTOs\Common\AbstractDTO;

class SendOtpDto extends AbstractDTO
{
    protected string $phone;
    protected string $action;
    protected string $userId;

    final public function toArray(): array
    {
        return [
            'phone' => $this->phone,
            'action' => $this->action
        ];
    }

    final protected function map(array $data): bool
    {
        $this->phone = $data['phone'];
        $this->action = $data['action'];
        return true;
    }

    final public function getPhone(): ?string
    {
        return $this->phone;
    }

    final public function getAction(): ?string
    {
        return $this->action;
    }

    public function setUserId($userId)
    {
        $this->userId = $userId;
    }

    public function getUserId()
    {
        return $this->userId;
    }
}
