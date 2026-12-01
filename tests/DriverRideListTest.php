<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\City;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use App\Repository\DriverRideList;
use PHPUnit\Framework\TestCase;

final class DriverRideListTest extends TestCase
{
    public function testHistoriqueDuConducteur(): void
    {
        $driver = new Account('conducteur@example.test', 'Conducteur', true);
        $ride = new Ride($driver, new Vehicle($driver, 'Berline', 2), 2);
        $arrival = new \DateTimeImmutable('2026-12-08T10:00:00Z');
        $stop = new RideStop($ride, new City('Marrakech'), 1, $arrival, 0);

        self::assertSame('Publié', DriverRideList::state($ride, $stop, $arrival->modify('-1 second')));
        self::assertSame('Terminé', DriverRideList::state($ride, $stop, $arrival));
    }
}
