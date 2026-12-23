<?php

namespace App\Models;

use App\Models\Concerns\DeletesPublicFiles;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class SiteSetting extends Model
{
    use DeletesPublicFiles;

    public const SINGLETON_ID = 1;

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'site_name',
        'header_logo',
        'footer_logo',
        'favicon',
        'default_og_image',
        'logo_link',
        'footer_description',
        'copyright_text',
        'address',
        'default_meta_description',
        'contact_email',
        'contact_phone',
        'whatsapp_number',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'default_meta_title',
    ];

    protected static function booted(): void
    {
        static::creating(function (SiteSetting $settings): void {
            if ((int) $settings->getKey() !== self::SINGLETON_ID || self::query()->exists()) {
                throw new LogicException('Only the global site settings singleton may exist.');
            }
        });

        static::deleting(function (): never {
            throw new LogicException('The global site settings singleton cannot be deleted.');
        });

        static::updated(function (SiteSetting $settings): void {
            $replacedFiles = collect([
                'header_logo',
                'footer_logo',
                'favicon',
                'default_og_image',
            ])
                ->filter(fn (string $attribute): bool => $settings->wasChanged($attribute))
                ->map(fn (string $attribute): mixed => $settings->getRawOriginal($attribute));

            $settings->deletePublicFiles($replacedFiles);
        });
    }
}
