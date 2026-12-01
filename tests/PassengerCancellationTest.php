<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Booking;
use App\Service\PassengerCancellation;
use PHPUnit\Framework\TestCase;

final class PassengerCancellationTest extends TestCase
{
    public function testSeuleUneReservationConfirmeeAvantEmbarquementEstAnnulable(): void
    {
        $departure = new \DateTimeImmutable('2026-12-05T09:00:00Z');
        self::assertTrue(PassengerCancellation::mayCancel(Booking::CONFIRMED, $departure, $departure->modify('-1 second')));
        self::assertFalse(PassengerCancellation::mayCancel(Booking::CONFIRMED, $departure, $departure));
        self::assertFalse(PassengerCancellation::mayCancel(Booking::CANCELLED_BY_DRIVER, $departure, $departure->modify('-1 second')));
    }
}
