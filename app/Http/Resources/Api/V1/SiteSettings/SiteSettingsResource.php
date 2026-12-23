<?php

namespace App\Http\Resources\Api\V1\SiteSettings;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingsResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'branding' => [
                'site_name' => $this->resource->site_name,
                'header_logo_url' => $this->publicUrl($this->resource->header_logo),
                'footer_logo_url' => $this->publicUrl($this->resource->footer_logo),
                'logo_link' => $this->resource->logo_link,
                'favicon_url' => $this->publicUrl($this->resource->favicon),
            ],
            'contact' => [
                'email' => $this->resource->contact_email,
                'phone' => $this->resource->contact_phone,
                'whatsapp_number' => $this->resource->whatsapp_number,
                'address' => $this->resource->address,
            ],
            'footer' => [
                'description' => $this->resource->footer_description,
                'copyright_text' => $this->resource->copyright_text,
            ],
            'social_links' => [
                'facebook' => $this->resource->facebook_url,
                'instagram' => $this->resource->instagram_url,
                'linkedin' => $this->resource->linkedin_url,
                'youtube' => $this->resource->youtube_url,
            ],
            'seo_defaults' => [
                'title' => $this->resource->default_meta_title,
                'description' => $this->resource->default_meta_description,
                'og_image_url' => $this->publicUrl($this->resource->default_og_image),
            ],
        ];
    }

    private function publicUrl(?string $path): ?string
    {
        return blank($path) ? null : Storage::disk('public')->url($path);
    }
}
