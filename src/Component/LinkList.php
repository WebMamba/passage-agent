<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Component;

use Crew\Cockpit\Attribute\AsAgentComponent;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('PassageAgent:LinkList', template: '@PassageAgent/components/LinkList.html.twig')]
#[AsAgentComponent(
    description: <<<'TXT'
Render a card list of external links (cruising guides, official formalities, places…).
Use when your answer benefits from a set of clickable pointers rather than plain text.
Never invent URLs.
TXT,
    tool: 'render_link_list',
    forModel: 'Showed the links to the skipper.',
)]
final class LinkList
{
    /** Short heading for the list (e.g. "Formalities in French Polynesia"). */
    public string $title = '';

    /** @var list<LinkItem> Clickable entries: each has a title, a URL, and an optional short description. */
    public array $items = [];

    public function safeUrl(string $url): string
    {
        $scheme = strtolower((string) parse_url($url, \PHP_URL_SCHEME));

        return \in_array($scheme, ['http', 'https'], true) ? $url : '#';
    }
}
