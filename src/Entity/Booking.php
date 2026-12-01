<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'idx_booking_ride_status', columns: ['ride_id', 'status'])]
class Booking
{
    public const CONFIRMED = 'confirmed';
    public const CANCELLED_BY_PASSENGER = 'cancelled_by_passenger';
    public const CANCELLED_BY_DRIVER = 'cancelled_by_driver';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Ride $ride;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Account $passenger;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private RideStop $departure;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private RideStop $arrival;

    #[ORM\Column(type: 'smallint')]
    private int $quantity;

    #[ORM\Column]
    private int $amount;

    #[ORM\Column(length: 25)]
    private string $status = self::CONFIRMED;

    #[ORM\Column(length: 12)]
    private string $paymentStatus = 'simulated';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $cancelledAt = null;

    public function __construct(
        Ride $ride, Account $passenger, RideStop $departure, RideStop $arrival, int $quantity, int $amount,
    ) {
        if ($departure->getRide() !== $ride || $arrival->getRide() !== $ride
            || $departure->getPosition() >= $arrival->getPosition() || $quantity < 1 || $quantity > $ride->getCapacity()
            || $amount < 0 || $passenger === $ride->getDriver()) {
            throw new \InvalidArgumentException('Cette portion ou quantité ne peut pas être réservée.');
        }

        $this->ride = $ride;
        $this->passenger = $passenger;
        $this->departure = $departure;
        $this->arrival = $arrival;
        $this->quantity = $quantity;
        $this->amount = $amount;
        $this->createdAt = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRide(): Ride
    {
        return $this->ride;
    }

    public function getPassenger(): Account
    {
        return $this->passenger;
    }

    public function getDeparture(): RideStop
    {
        return $this->departure;
    }

    public function getArrival(): RideStop
    {
        return $this->arrival;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPaymentStatus(): string
    {
        return $this->paymentStatus;
    }
}
