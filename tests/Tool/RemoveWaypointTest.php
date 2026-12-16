<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tests\Tool;

use PHPUnit\Framework\TestCase;
use WebMamba\PassageAgent\Passage\PassagePlan;
use WebMamba\PassageAgent\Tool\RemoveWaypoint;

final class RemoveWaypointTest extends TestCase
{
    public function testAWaypointIsRemovedByItsNameWhateverItsCase(): void
    {
        $plan = new PassagePlan();
        $plan->add('Balboa', 8.9, -79.5);
        $plan->add('Hiva Oa', -9.8, -139.0);

        self::assertSame('Removed waypoint "balboa" from the passage plan.', (new RemoveWaypoint())('balboa', $plan));
        self::assertSame(['Hiva Oa'], array_map(static fn ($waypoint): string => $waypoint->name, $plan->waypoints));
    }

    public function testAWaypointThatIsNotInThePlanChangesNothing(): void
    {
        self::assertSame('There is no "Bora Bora" in the passage plan, so nothing changed.', (new RemoveWaypoint())('Bora Bora', new PassagePlan()));
    }
}
