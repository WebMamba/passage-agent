<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tests\Tool;

use Crew\Interrupt\Answer;
use PHPUnit\Framework\TestCase;
use WebMamba\PassageAgent\Tool\ReserveMooring;

final class ReserveMooringTest extends TestCase
{
    private const array PAPEETE = ['marina' => 'Marina Papeete', 'island' => 'Tahiti', 'arrival' => '2027-05-12', 'nights' => 4, 'boatLengthMeters' => 13.5];

    public function testTheSkipperIsAlwaysAskedFirst(): void
    {
        self::assertSame('Reserve a mooring at Marina Papeete (Tahiti) from 2027-05-12 for 4 night(s), 13.5 m boat?', (new ReserveMooring())->interrupt('reserve_mooring', self::PAPEETE));
    }

    public function testASkipperWhoApprovesGetsAReservation(): void
    {
        $result = (new ReserveMooring())->resume('reserve_mooring', self::PAPEETE, new Answer('id', '', ['approved' => true]));

        self::assertMatchesRegularExpression('/^Mooring reserved at Marina Papeete from 2027-05-12 for 4 night\(s\)\. Reference: [0-9A-F]{6}\./', $result);
    }

    public function testASkipperWhoDeclinesOrDoesNotAnswerReservesNothing(): void
    {
        $tool = new ReserveMooring();

        self::assertSame('The skipper declined: nothing was reserved.', $tool->resume('reserve_mooring', self::PAPEETE, new Answer('id', '', ['approved' => false])));
        self::assertSame('The skipper declined: nothing was reserved.', $tool->resume('reserve_mooring', self::PAPEETE, new Answer('id', '', cancelled: true)));
    }
}
