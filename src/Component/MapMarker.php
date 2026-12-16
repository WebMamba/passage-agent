<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Component;

final readonly class MapMarker
{
    public function __construct(
        /** Latitude of the marker in decimal degrees, WGS84. */
        public float $lat = 0.0,
        /** Longitude of the marker in decimal degrees, WGS84. */
        public float $lng = 0.0,
        /** Short human-readable label, e.g. "Atuona, Hiva Oa". */
        public string $title = '',
        /** Optional one-sentence detail shown in the marker popup. */
        public ?string $description = null,
    ) {
    }
}
