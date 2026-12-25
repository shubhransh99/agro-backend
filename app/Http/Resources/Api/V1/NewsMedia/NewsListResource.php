<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsListResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'featured_image_url' => $this->publicUrl($this->featured_image),
            'author_name' => $this->author_name,
            'author_avatar_url' => $this->publicUrl($this->author_avatar),
            'read_time_minutes' => $this->read_time_minutes,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->toIso8601String(),
            'category' => NewsMediaCategoryResource::make($this->whenLoaded('category')),
        ];
    }

    private function publicUrl(?string $path): ?string
    {
        return filled($path) ? Storage::disk('public')->url($path) : null;
    }
}
