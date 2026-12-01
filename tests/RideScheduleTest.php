<?php

declare(strict_types=1);

namespace App\Tests;

use App\Form\RideSchedule;
use PHPUnit\Framework\TestCase;

final class RideScheduleTest extends TestCase
{
    public function testUneEtapePeutAvoirLieuLeLendemain(): void
    {
        $times = RideSchedule::parse(
            ['2026-12-05T23:30', '2026-12-06T01:30'],
            new \DateTimeImmutable('2026-12-01 UTC'),
        );

        self::assertSame(7200, $times[1]->getTimestamp() - $times[0]->getTimestamp());
    }

    public function testLesHorairesInversesSontRefuses(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        RideSchedule::parse(
            ['2026-12-05T15:00', '2026-12-05T14:00'],
            new \DateTimeImmutable('2026-12-01 UTC'),
        );
    }
}
