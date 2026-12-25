<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use Illuminate\Http\Request;

class EventDetailResource extends EventListResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'content' => $this->rendered_content,
            'schedules' => EventScheduleResource::collection($this->whenLoaded('schedules')),
            'gallery' => GalleryImageResource::collection($this->whenLoaded('galleryImages')),
        ];
    }
}
