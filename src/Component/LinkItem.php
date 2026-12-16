<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Component;

final readonly class LinkItem
{
    public function __construct(
        /** Short label for the link, e.g. "Noonsite: French Polynesia". */
        public string $title = '',
        /** Absolute http(s) URL. */
        public string $url = '',
        /** Optional one-sentence detail shown under the title. */
        public ?string $description = null,
    ) {
    }
}
