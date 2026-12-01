<?php

declare(strict_types=1);

namespace App\Tests;

use App\Repository\RideSearch;
use PHPUnit\Framework\TestCase;

final class RideSearchTest extends TestCase
{
    public function testRechercheParDateMarocaine(): void
    {
        [$start, $end] = RideSearch::localDay('2026-12-05');
        $local = new \DateTimeZone('Africa/Casablanca');
        self::assertSame('2026-12-05 00:00', $start->setTimezone($local)->format('Y-m-d H:i'));
        self::assertSame('2026-12-06 00:00', $end->setTimezone($local)->format('Y-m-d H:i'));
        self::assertSame('UTC', $start->getTimezone()->getName());
        self::assertSame('UTC', $end->getTimezone()->getName());
    }

    public function testUneDateImpossibleEstRefusee(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        RideSearch::localDay('2026-02-30');
    }
}
