<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\City;
use App\Entity\Review;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use PHPUnit\Framework\TestCase;

final class ReviewTest extends TestCase
{
    private Booking $booking;
    private Account $driver;
    private Account $passenger;
    private \DateTimeImmutable $arrival;

    protected function setUp(): void
    {
        $this->driver = new Account('conducteur@example.test', 'Conducteur', true);
        $this->passenger = new Account('passager@example.test', 'Passager');
        $this->arrival = new \DateTimeImmutable('2026-12-05T11:00:00Z');
        $ride = new Ride($this->driver, new Vehicle($this->driver, 'Berline', 3), 2);
        $from = new RideStop($ride, new City('Agadir'), 0, $this->arrival->modify('-2 hours'), 2500);
        $to = new RideStop($ride, new City('Marrakech'), 1, $this->arrival, 0);
        $this->booking = new Booking($ride, $this->passenger, $from, $to, 1, 2500);
    }

    public function testLesParticipantsPeuventSeNoterMutuellement(): void
    {
        self::assertSame($this->passenger, (new Review($this->booking, $this->driver, 4, '', $this->arrival))->getRecipient());
        self::assertSame($this->driver, (new Review($this->booking, $this->passenger, 5, '', $this->arrival))->getRecipient());
    }

    public function testUnAvisAnticipeEstRefuse(): void
    {
        $this->expectException(\DomainException::class);
        new Review($this->booking, $this->driver, 4, '', $this->arrival->modify('-1 second'));
    }

    public function testUnTiersNePeutPasNoter(): void
    {
        $this->expectException(\DomainException::class);
        new Review($this->booking, new Account('tiers@example.test', 'Tiers'), 4, '', $this->arrival);
    }
}
