<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\BookingService;
use PHPUnit\Framework\TestCase;

final class BookingServiceTest extends TestCase
{
    public function testLeTarifAdditionneLesSegmentsDeLaPortion(): void
    {
        self::assertSame(7000, BookingService::quote(3, 2, [
            ['position' => 0, 'price_to_next' => 1500, 'occupied' => 0],
            ['position' => 1, 'price_to_next' => 2000, 'occupied' => 1],
        ]));
    }

    public function testUnSeulSegmentSatureSuffitPourRefuser(): void
    {
        $this->expectException(\DomainException::class);
        BookingService::quote(3, 2, [
            ['position' => 0, 'price_to_next' => 1500, 'occupied' => 0],
            ['position' => 1, 'price_to_next' => 2000, 'occupied' => 2],
        ]);
    }
}
