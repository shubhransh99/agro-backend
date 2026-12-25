<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventListResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'featured_image_url' => $this->publicUrl($this->featured_image),
            'location' => $this->location,
            'status' => $this->status->value,
            'first_starts_at' => $this->first_starts_at?->toIso8601String(),
            'category' => NewsMediaCategoryResource::make($this->whenLoaded('category')),
        ];
    }

    private function publicUrl(?string $path): ?string
    {
        return filled($path) ? Storage::disk('public')->url($path) : null;
    }
}
