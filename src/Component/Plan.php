<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Component;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\Map\Icon\Icon;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Marker;
use Symfony\UX\Map\Point;
use Symfony\UX\Map\Polyline;
use WebMamba\PassageAgent\Boat\BoatInstruments;
use WebMamba\PassageAgent\Boat\BoatReading;
use WebMamba\PassageAgent\Passage\Legs;
use WebMamba\PassageAgent\Passage\NextWaypoint;

/**
 * The passage plan the way a chart plotter shows it: the course to steer to the next
 * waypoint, the boat's instruments, the legs and the chart. The zone gives it the
 * shared state `plan` each time it changes; everything else is computed from it.
 */
#[AsLiveComponent('PassageAgent:Plan', template: '@PassageAgent/components/Plan.html.twig')]
final class Plan
{
    use DefaultActionTrait;

    /**
     * @var array{waypoints?: list<array{name: string, lat: float, lng: float, note?: string}>}
     */
    #[LiveProp(writable: true)]
    public array $plan = ['waypoints' => []];

    public function __construct(
        private readonly BoatInstruments $instruments,
    ) {
    }

    /**
     * @return list<array{name: string, lat: float, lng: float, note?: string}>
     */
    public function getWaypoints(): array
    {
        return $this->plan['waypoints'] ?? [];
    }

    /**
     * @return list<array{from: string, to: string, nm: int, days: float}>
     */
    public function getLegs(): array
    {
        return Legs::between($this->getWaypoints());
    }

    public function getTotalNm(): int
    {
        return Legs::totalNm($this->getLegs());
    }

    public function getTotalDays(): float
    {
        return Legs::totalDays($this->getLegs());
    }

    public function getBoat(): BoatReading
    {
        return $this->instruments->read();
    }

    public function getNext(): ?NextWaypoint
    {
        return NextWaypoint::ahead($this->getBoat()->position, $this->getWaypoints());
    }

    public function getTrueWindAngle(): int
    {
        $boat = $this->getBoat();

        return (int) round(fmod($boat->windDirectionDegrees - $boat->headingDegrees + 540.0, 360.0) - 180.0);
    }

    public static function formatCoordinate(float $value, string $positive, string $negative): string
    {
        $abs = abs($value);
        $degrees = (int) floor($abs);

        return \sprintf('%02d°%04.1f′%s', $degrees, ($abs - $degrees) * 60, $value < 0 ? $negative : $positive);
    }

    public function getChart(): Map
    {
        $boat = $this->getBoat();
        $waypoints = $this->getWaypoints();
        $chart = (new Map())
            ->center($boat->position)
            ->zoom(4)
            ->fitBoundsToMarkers([] !== $waypoints);

        $points = [];
        foreach ($waypoints as $i => $waypoint) {
            $points[] = $point = new Point((float) $waypoint['lat'], (float) $waypoint['lng']);
            $chart->addMarker(new Marker(
                position: $point,
                title: $waypoint['name'],
                icon: Icon::svg(\sprintf(
                    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><circle cx="12" cy="12" r="10" fill="#ea580c" stroke="#fff" stroke-width="2"/><text x="12" y="16" text-anchor="middle" font-size="11" font-weight="700" font-family="sans-serif" fill="#fff">%d</text></svg>',
                    $i + 1,
                )),
            ));
        }

        if (\count($points) > 1) {
            $chart->addPolyline(new Polyline(points: $points, extra: ['style' => 'route']));
        }

        if (null !== $next = $this->getNext()) {
            $chart->addPolyline(new Polyline(points: [$boat->position, $next->position], extra: ['style' => 'course']));
        }

        $chart->addMarker(new Marker(
            position: $boat->position,
            title: 'Boat',
            icon: Icon::svg(\sprintf(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40"><g transform="rotate(%d 20 20)"><path d="M20 3 L27 30 L20 25 L13 30 Z" fill="#0ea5e9" stroke="#fff" stroke-width="2" stroke-linejoin="round"/></g></svg>',
                (int) $boat->headingDegrees,
            )),
        ));

        return $chart;
    }
}
