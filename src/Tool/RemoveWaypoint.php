<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tool;

use Symfony\AI\Agent\Toolbox\Attribute\AsTool;
use WebMamba\PassageAgent\Passage\PassagePlan;

#[AsTool(
    name: 'remove_waypoint',
    description: 'Remove a waypoint from the passage plan, by its name.',
)]
final readonly class RemoveWaypoint
{
    /**
     * @param string $name name of the waypoint, as shown in the passage plan
     */
    public function __invoke(string $name, PassagePlan $plan): string
    {
        return $plan->remove($name)
            ? \sprintf('Removed waypoint "%s" from the passage plan.', $name)
            : \sprintf('There is no "%s" in the passage plan, so nothing changed.', $name);
    }
}
