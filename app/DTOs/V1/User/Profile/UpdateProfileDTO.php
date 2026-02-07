<?php

namespace App\DTOs\V1\User\Profile;

use App\DTOs\Common\AbstractDTO;

class UpdateProfileDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $phone;
    protected ?string $image;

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

    final public function getImage(): ?string
    {
        return $this->image;
    }

    public function toArray(): array
    {
        return [
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'phone'      => $this->phone,
            'image'      => $this->image,
            ];
    }

    final protected function map(array $data): bool
    {
        $this->first_name = getIfSet( $data,'first_name');
        $this->last_name = getIfSet( $data,'last_name');
        $this->phone = getIfSet( $data,'phone');
        $this->image = getIfSet( $data,'image');
        return true;
    }
}
