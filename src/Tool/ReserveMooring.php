<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tool;

use Crew\Interrupt\Answer;
use Crew\Interrupt\InterruptingTool;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool(
    name: 'reserve_mooring',
    description: <<<'TXT'
Reserve a mooring buoy or a marina berth for the user's boat. The skipper is always
asked to confirm before anything is reserved: call it directly, do not ask in text first.
TXT,
)]
final readonly class ReserveMooring implements InterruptingTool
{
    /**
     * @param string $marina           Name of the marina or mooring field (e.g. "Marina Papeete").
     * @param string $island           Island or port (e.g. "Tahiti").
     * @param string $arrival          expected arrival date, ISO 8601 (YYYY-MM-DD)
     * @param int    $nights           number of nights
     * @param float  $boatLengthMeters length overall of the boat, in meters
     */
    public function __invoke(string $marina, string $island, string $arrival, int $nights = 3, float $boatLengthMeters = 12.0): string
    {
        throw new \LogicException('reserve_mooring always asks the skipper first: Crew calls resume() with the answer.');
    }

    public function interrupt(string $tool, array $arguments): string
    {
        return \sprintf(
            'Reserve a mooring at %s (%s) from %s for %d night(s), %.1f m boat?',
            self::string($arguments['marina'] ?? null, 'the marina'),
            self::string($arguments['island'] ?? null, '?'),
            self::string($arguments['arrival'] ?? null, '?'),
            self::int($arguments['nights'] ?? null, 3),
            self::float($arguments['boatLengthMeters'] ?? null, 12.0),
        );
    }

    public function resume(string $tool, array $arguments, Answer $answer): string
    {
        $approved = !$answer->cancelled && \is_array($answer->payload) && true === ($answer->payload['approved'] ?? false);
        if (!$approved) {
            return 'The skipper declined: nothing was reserved.';
        }

        $reference = strtoupper(substr(hash('xxh3', serialize($arguments)), 0, 6));

        return \sprintf(
            'Mooring reserved at %s from %s for %d night(s). Reference: %s. Call the harbour master on VHF 12 on approach.',
            self::string($arguments['marina'] ?? null, 'the marina'),
            self::string($arguments['arrival'] ?? null, '?'),
            self::int($arguments['nights'] ?? null, 1),
            $reference,
        );
    }

    private static function string(mixed $value, string $default): string
    {
        return \is_string($value) && '' !== $value ? $value : $default;
    }

    private static function int(mixed $value, int $default): int
    {
        return \is_int($value) ? $value : $default;
    }

    private static function float(mixed $value, float $default): float
    {
        return \is_int($value) || \is_float($value) ? (float) $value : $default;
    }
}
