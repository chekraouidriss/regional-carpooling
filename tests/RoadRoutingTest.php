<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\RoadRouting;
use PHPUnit\Framework\TestCase;

final class RoadRoutingTest extends TestCase
{
    public function testLeTarifSuggereUtiliseLaDistanceRoutiere(): void
    {
        self::assertSame(5000, RoadRouting::suggestedPrice(100000));
        self::assertSame(60, RoadRouting::suggestedPrice(1195));
    }
}
