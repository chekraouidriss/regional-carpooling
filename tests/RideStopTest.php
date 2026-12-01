<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\City;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use PHPUnit\Framework\TestCase;

final class RideStopTest extends TestCase
{
    public function testLHeureDeLEtapeEstStockeeEnUtc(): void
    {
        $driver = new Account('conducteur@example.test', 'Conducteur', true);
        $ride = new Ride($driver, new Vehicle($driver, 'Berline', 3), 2);
        $stop = new RideStop($ride, new City('Agadir'), 0, new \DateTimeImmutable('2026-12-05 08:00+01:00'), 2500);

        self::assertSame('07:00 UTC', $stop->getPassingAt()->format('H:i T'));
        self::assertSame(2500, $stop->getPriceToNext());
    }
}
