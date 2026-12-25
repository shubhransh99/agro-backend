<?php

namespace App\Models;

use App\Enums\NewsMediaGroup;
use App\Enums\PublicationStatus;
use App\Models\Concerns\DeletesPublicFiles;
use App\Services\NewsMedia\RichContentAttachmentManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class NewsPost extends Model
{
    use DeletesPublicFiles;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'featured_image',
        'content',
        'author_name',
        'author_avatar',
        'read_time_minutes',
        'status',
        'is_featured',
        'sort_order',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    /** @var array<int, string> */
    private array $publicFilesPendingDeletion = [];

    /** @var array<int, string> */
    private array $richContentAttachmentsPendingDeletion = [];

    protected static function booted(): void
    {
        static::creating(function (NewsPost $post): void {
            if (! array_key_exists('sort_order', $post->getAttributes()) || $post->getAttribute('sort_order') === null) {
                $post->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (NewsPost $post): void {
            $post->read_time_minutes = self::calculateReadTime($post->content);

            $errors = [];
            $category = $post->category()->first();

            if ($category?->group !== NewsMediaGroup::News) {
                $errors['category_id'] = 'The selected category must belong to the news group.';
            }

            if ($post->status === PublicationStatus::Published) {
                foreach ([
                    'excerpt' => 'An excerpt is required before publishing.',
                    'featured_image' => 'A featured image is required before publishing.',
                    'content' => 'Content is required before publishing.',
                    'author_name' => 'An author name is required before publishing.',
                ] as $attribute => $message) {
                    if (blank($post->getAttribute($attribute))) {
                        $errors[$attribute] = $message;
                    }
                }

                $wasPublished = $post->exists
                    && $post->getRawOriginal('status') === PublicationStatus::Published->value;

                if (! $wasPublished && blank($post->published_at)) {
                    $post->published_at = now();
                }
            }

            if ($post->published_at?->isFuture()) {
                $errors['published_at'] = 'The publication date cannot be in the future.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        });

        static::updated(function (NewsPost $post): void {
            $replacedFiles = collect(['featured_image', 'author_avatar'])
                ->filter(fn (string $attribute): bool => $post->wasChanged($attribute))
                ->map(fn (string $attribute): mixed => $post->getRawOriginal($attribute));

            $post->deletePublicFilesAfterCommit($replacedFiles);

            if ($post->wasChanged('content')) {
                $attachments = app(RichContentAttachmentManager::class);
                $oldPaths = $attachments->extractAttachmentPaths(
                    $post->getRawOriginal('content'),
                    RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
                );
                $newPaths = $attachments->extractAttachmentPaths(
                    $post->content,
                    RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
                );

                $attachments->deletePublicFilesAfterCommit(
                    array_diff($oldPaths, $newPaths),
                    RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
                );
            }
        });

        static::deleting(function (NewsPost $post): void {
            $post->publicFilesPendingDeletion = collect([
                $post->featured_image,
                $post->author_avatar,
            ])->filter()->all();
            $post->richContentAttachmentsPendingDeletion = app(RichContentAttachmentManager::class)
                ->extractAttachmentPaths(
                    $post->content,
                    RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
                );
        });

        static::deleted(function (NewsPost $post): void {
            $post->deletePublicFilesAfterCommit($post->publicFilesPendingDeletion);
            app(RichContentAttachmentManager::class)->deletePublicFilesAfterCommit(
                $post->richContentAttachmentsPendingDeletion,
                RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
            );
        });
    }

    protected function casts(): array
    {
        return [
            'read_time_minutes' => 'integer',
            'status' => PublicationStatus::class,
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsMediaCategory::class, 'category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublicationStatus::Published);
    }

    private static function calculateReadTime(?string $content): ?int
    {
        if (blank($content)) {
            return null;
        }

        $plainText = trim(html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plainText === '') {
            return null;
        }

        preg_match_all("/[\\p{L}\\p{N}]+(?:['’\u{2010}-][\\p{L}\\p{N}]+)*/u", $plainText, $matches);

        return max(1, (int) ceil(count($matches[0]) / 200));
    }
}
