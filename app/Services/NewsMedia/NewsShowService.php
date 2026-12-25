<?php

namespace App\Services\NewsMedia;

use App\Models\NewsPost;

class NewsShowService
{
    public function __construct(private readonly NewsMediaRichContentRenderer $renderer) {}

    public function findBySlug(string $slug): NewsPost
    {
        $post = NewsPost::query()
            ->published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $post->setAttribute('rendered_content', $this->renderer->render(
            $post->content,
            RichContentAttachmentManager::NEWS_CONTENT_PREFIX,
        ));
        $post->setRelation('relatedPosts', NewsPost::query()
            ->published()
            ->with('category')
            ->where('category_id', $post->category_id)
            ->whereKeyNot($post->getKey())
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderBy('id')
            ->limit(6)
            ->get());

        return $post;
    }
}
