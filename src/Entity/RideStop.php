<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_ride_stop_position', columns: ['ride_id', 'position'])]
#[ORM\Index(name: 'idx_ride_stop_departure', columns: ['city_id', 'passing_at'])]
class RideStop
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Ride $ride;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private City $city;

    #[ORM\Column(type: 'smallint')]
    private int $position;

    #[ORM\Column]
    private \DateTimeImmutable $passingAt;

    #[ORM\Column]
    private int $priceToNext;

    public function __construct(Ride $ride, City $city, int $position, \DateTimeImmutable $passingAt, int $priceToNext)
    {
        if ($position < 0 || $position > 32767 || $priceToNext < 0 || $priceToNext > 10000000) {
            throw new \InvalidArgumentException('La position ou le prix de l’étape est invalide.');
        }

        $this->ride = $ride;
        $this->city = $city;
        $this->position = $position;
        $this->passingAt = $passingAt->setTimezone(new \DateTimeZone('UTC'));
        $this->priceToNext = $priceToNext;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRide(): Ride
    {
        return $this->ride;
    }

    public function getCity(): City
    {
        return $this->city;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function getPassingAt(): \DateTimeImmutable
    {
        return $this->passingAt;
    }

    public function getPriceToNext(): int
    {
        return $this->priceToNext;
    }
}
