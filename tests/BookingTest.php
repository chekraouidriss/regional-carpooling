<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\City;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use PHPUnit\Framework\TestCase;

final class BookingTest extends TestCase
{
    public function testLaReservationFigeLeMontantSimule(): void
    {
        $driver = new Account('conducteur@example.test', 'Conducteur', true);
        $passenger = new Account('passager@example.test', 'Passager');
        $ride = new Ride($driver, new Vehicle($driver, 'Berline', 3), 2);
        $from = new RideStop($ride, new City('Agadir'), 0, new \DateTimeImmutable('tomorrow'), 2500);
        $to = new RideStop($ride, new City('Marrakech'), 1, new \DateTimeImmutable('+2 days'), 0);
        $booking = new Booking($ride, $passenger, $from, $to, 2, 5000);

        self::assertSame(5000, $booking->getAmount());
        self::assertSame('simulated', $booking->getPaymentStatus());
        $this->expectException(\InvalidArgumentException::class);
        new Booking($ride, $passenger, $to, $from, 1, 2500);
    }
}
