<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryImageResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'image_url' => filled($this->image) ? Storage::disk('public')->url($this->image) : null,
            'alt_text' => $this->alt_text,
            'caption' => $this->caption,
            'event' => $this->whenLoaded('event', fn (): ?array => $this->event === null ? null : [
                'title' => $this->event->title,
                'slug' => $this->event->slug,
            ]),
        ];
    }
}
