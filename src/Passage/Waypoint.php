<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Passage;

final class Waypoint
{
    public function __construct(
        public string $name,
        public float $lat,
        public float $lng,
        public string $note = '',
    ) {
    }
}
