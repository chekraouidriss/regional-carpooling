<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\DriverCancellation;
use PHPUnit\Framework\TestCase;

final class DriverCancellationTest extends TestCase
{
    public function testLeConducteurDoitAnnulerAvantLaPremiereEtape(): void
    {
        $start = new \DateTimeImmutable('2026-12-05T09:00:00Z');
        self::assertTrue(DriverCancellation::mayCancel($start, $start->modify('-1 second')));
        self::assertFalse(DriverCancellation::mayCancel($start, $start));
        self::assertFalse(DriverCancellation::mayCancel(null, $start));
    }
}
