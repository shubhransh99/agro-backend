<?php

namespace App\Services\NewsMedia;

use DOMDocument;
use DOMElement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RichContentAttachmentManager
{
    public const EVENT_CONTENT_PREFIX = 'news-media/events/content/';

    public const NEWS_CONTENT_PREFIX = 'news-media/news/content/';

    public function authorizeImages(?string $content, string $prefix): ?string
    {
        if (blank($content)) {
            return $content;
        }

        $fragment = $this->parseFragment($content);

        if ($fragment === null) {
            return preg_replace('/<\s*img\b[^>]*>?/is', '', $content) ?? '';
        }

        [$document, $root] = $fragment;
        $images = [];

        foreach ($root->getElementsByTagName('img') as $image) {
            $images[] = $image;
        }

        foreach ($images as $image) {
            $path = trim($image->getAttribute('data-id'));

            if (! $this->isPathWithinPrefix($path, $prefix)
                || ! Storage::disk('public')->exists($path)) {
                $image->parentNode?->removeChild($image);

                continue;
            }

            $image->removeAttribute('src');
        }

        return $this->innerHtml($document, $root);
    }

    /** @return array<int, string> */
    public function extractAttachmentPaths(?string $content, string $prefix): array
    {
        if (blank($content)) {
            return [];
        }

        $fragment = $this->parseFragment($content);

        if ($fragment === null) {
            return [];
        }

        [, $root] = $fragment;
        $paths = [];

        foreach ($root->getElementsByTagName('img') as $image) {
            $path = trim($image->getAttribute('data-id'));

            if ($this->isPathWithinPrefix($path, $prefix)) {
                $paths[] = $path;
            }
        }

        return array_values(array_unique($paths));
    }

    /** @param iterable<int, mixed> $paths */
    public function deletePublicFilesAfterCommit(iterable $paths, string $prefix): void
    {
        $validPaths = [];

        foreach ($paths as $path) {
            if (is_string($path) && $this->isPathWithinPrefix(trim($path), $prefix)) {
                $validPaths[] = trim($path);
            }
        }

        $validPaths = array_values(array_unique($validPaths));

        if ($validPaths === []) {
            return;
        }

        DB::afterCommit(static function () use ($validPaths): void {
            Storage::disk('public')->delete($validPaths);
        });
    }

    /** @return array{DOMDocument, DOMElement}|null */
    private function parseFragment(string $content): ?array
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorHandling = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadHTML(
                '<?xml encoding="UTF-8"><div data-news-media-content-root="true">'.$content.'</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET,
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorHandling);
        }

        $root = $document->documentElement;

        if (! $loaded || ! $root instanceof DOMElement || $root->tagName !== 'div') {
            return null;
        }

        return [$document, $root];
    }

    private function innerHtml(DOMDocument $document, DOMElement $root): string
    {
        $html = '';

        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }

    private function isPathWithinPrefix(string $path, string $prefix): bool
    {
        if ($path === '' || $prefix === '' || ! str_ends_with($prefix, '/')) {
            return false;
        }

        if (str_contains($path, "\0") || str_contains($path, '\\')) {
            return false;
        }

        $decodedPath = $path;

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $decodedPath = rawurldecode($decodedPath);
        }

        if (! str_starts_with($path, $prefix) || ! str_starts_with($decodedPath, $prefix)) {
            return false;
        }

        $suffix = substr($decodedPath, strlen($prefix));

        if ($suffix === '') {
            return false;
        }

        foreach (explode('/', $suffix) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return false;
            }
        }

        return ! str_contains($decodedPath, "\0") && ! str_contains($decodedPath, '\\');
    }
}
