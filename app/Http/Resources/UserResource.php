<?php

namespace App\Http\Resources;

use App\Enum\MediaTypes;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function __construct($resource, private ?string $token = null)
    {
        parent::__construct($resource);
    }

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->full_phone,
            'email' => $this->email,
            'account_verified' => $this->account_verified,
            'is_completed' => $this->is_completed,
            'image' => new MediaResource($this->getFirstMedia(MediaTypes::PROFILE_PICTURE->value)),
            'notifications_count' => 0, //TODO: implement notifications
            'access_token' => $this->when($this->token, $this->token),
        ];
    }
}
