<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\Vehicle;
use PHPUnit\Framework\TestCase;

final class VehicleTest extends TestCase
{
    public function testLeVehiculeEstAssocieASonProprietaire(): void
    {
        $owner = new Account('conducteur@example.test', 'Conducteur', true);
        $vehicle = new Vehicle($owner, ' Berline ', 3);

        self::assertSame($owner, $vehicle->getOwner());
        self::assertSame('Berline', $vehicle->getLabel());
        self::assertSame(3, $vehicle->getCapacity());
    }

    public function testLaCapaciteDoitEtrePositive(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Vehicle(new Account('conducteur@example.test', 'Conducteur', true), 'Berline', 0);
    }
}
