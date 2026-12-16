<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent;

/**
 * How the chart and the plan are lit: a shared state, so it stays with the conversation
 * and changes only Passage Agent's zone, never the cockpit around it.
 */
final class Theme
{
    public const array NAMES = ['light', 'dark', 'night'];

    public string $name = 'light';
}
