<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Passage;

/**
 * The passage plan the skipper sees beside the chat: a shared state, kept with the
 * conversation, that the agent's tools and the skipper both change.
 */
final class PassagePlan
{
    /**
     * @var list<Waypoint>
     */
    public array $waypoints = [];

    public function add(string $name, float $lat, float $lng, string $note = '', ?int $position = null): void
    {
        $waypoint = new Waypoint(trim($name), round($lat, 4), round($lng, 4), trim($note));
        if (null === $position || $position >= \count($this->waypoints)) {
            $this->waypoints[] = $waypoint;
        } else {
            array_splice($this->waypoints, max(0, $position), 0, [$waypoint]);
        }
    }

    public function remove(string $name): bool
    {
        foreach ($this->waypoints as $i => $waypoint) {
            if (0 === strcasecmp($waypoint->name, trim($name))) {
                array_splice($this->waypoints, $i, 1);

                return true;
            }
        }

        return false;
    }
}
