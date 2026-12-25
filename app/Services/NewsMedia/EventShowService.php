<?php

namespace App\Services\NewsMedia;

use App\Models\Event;

class EventShowService
{
    public function __construct(private readonly NewsMediaRichContentRenderer $renderer) {}

    public function findBySlug(string $slug): Event
    {
        $event = Event::query()
            ->publiclyVisible()
            ->with([
                'category',
                'schedules',
                'galleryImages' => fn ($query) => $query->active(),
            ])
            ->withMin('schedules as first_starts_at', 'starts_at')
            ->where('slug', $slug)
            ->firstOrFail();

        $event->setAttribute('rendered_content', $this->renderer->render(
            $event->content,
            RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
        ));

        return $event;
    }
}
