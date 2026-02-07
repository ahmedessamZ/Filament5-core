<?php

namespace App\Http\Resources;

use App\Enum\NotificationType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => getLocalizedKey($this->data, 'title'),
            'body' => getLocalizedKey($this->data, 'body'),
            'date' => $this->created_at->diffForHumans(),
            'is_seen' => (bool)$this->read_at,
            'action' => [
                'id' => null,
                'type' => NotificationType::ADMIN->value,
            ]
        ];
    }
}
