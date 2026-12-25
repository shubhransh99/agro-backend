<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use Illuminate\Http\Request;

class NewsDetailResource extends NewsListResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'content' => $this->rendered_content,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'related' => NewsListResource::collection($this->whenLoaded('relatedPosts')),
        ];
    }
}
