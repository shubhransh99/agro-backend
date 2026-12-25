<?php

namespace App\Services\NewsMedia;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class NewsMediaRichContentRenderer
{
    private HtmlSanitizer $sanitizer;

    public function __construct(private readonly RichContentAttachmentManager $attachmentManager)
    {
        $config = (new HtmlSanitizerConfig)
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('ul')
            ->allowElement('ol')
            ->allowElement('li')
            ->allowElement('strong')
            ->allowElement('em')
            ->allowElement('b')
            ->allowElement('i')
            ->allowElement('u')
            ->allowElement('s')
            ->allowElement('blockquote')
            ->allowElement('h1')
            ->allowElement('h2')
            ->allowElement('h3')
            ->allowElement('h4')
            ->allowElement('h5')
            ->allowElement('h6')
            ->allowElement('a', ['href', 'title'])
            ->allowElement('img', ['src', 'alt', 'title', 'width', 'height'])
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->withMaxInputLength(500000);

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function render(?string $content, string $prefix): ?string
    {
        if (blank($content)) {
            return null;
        }

        $authorizedContent = $this->attachmentManager->authorizeImages($content, $prefix);
        $rendered = RichContentRenderer::make($authorizedContent)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsVisibility('public')
            ->toUnsafeHtml();

        return $this->sanitizer->sanitize($rendered);
    }
}
