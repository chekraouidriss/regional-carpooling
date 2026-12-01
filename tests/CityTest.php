<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\City;
use PHPUnit\Framework\TestCase;

final class CityTest extends TestCase
{
    public function testLeNomEstNormalise(): void
    {
        self::assertSame('Agadir', (new City(' Agadir '))->getName());
    }

    public function testLeNomNePeutPasEtreVide(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new City(' ');
    }
}
