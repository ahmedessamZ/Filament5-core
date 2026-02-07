<?php

namespace App\Http\Resources;

use App\Enum\MediaTypes;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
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
            'title' => $this->title,
            'restaurant_id' => $this->restaurant_id ?? null,
            'image' => new MediaResource($this->getFirstMedia(MediaTypes::SLIDER->value)),
        ];
    }
}
