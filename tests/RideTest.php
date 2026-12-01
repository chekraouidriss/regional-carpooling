<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\Ride;
use App\Entity\Vehicle;
use PHPUnit\Framework\TestCase;

final class RideTest extends TestCase
{
    public function testLeTrajetRespecteLaCapaciteDuVehicule(): void
    {
        $driver = new Account('conducteur@example.test', 'Conducteur', true);
        $vehicle = new Vehicle($driver, 'Berline', 3);

        self::assertSame(3, (new Ride($driver, $vehicle, 3))->getCapacity());
        $this->expectException(\InvalidArgumentException::class);
        new Ride($driver, $vehicle, 4);
    }

    public function testLeVehiculeDoitAppartenirAuConducteur(): void
    {
        $driver = new Account('conducteur@example.test', 'Conducteur', true);
        $another = new Account('autre@example.test', 'Autre', true);

        $this->expectException(\InvalidArgumentException::class);
        new Ride($driver, new Vehicle($another, 'Berline', 3), 1);
    }
}
