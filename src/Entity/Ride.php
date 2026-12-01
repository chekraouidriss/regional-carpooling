<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Ride
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Account $driver;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Vehicle $vehicle;

    #[ORM\Column(type: 'smallint')]
    private int $capacity;

    #[ORM\Column]
    private bool $cancelled = false;

    public function __construct(Account $driver, Vehicle $vehicle, int $capacity)
    {
        if ($vehicle->getOwner() !== $driver || !in_array('ROLE_DRIVER', $driver->getRoles(), true)) {
            throw new \InvalidArgumentException('Le conducteur doit utiliser son propre véhicule.');
        }
        if ($capacity < 1 || $capacity > $vehicle->getCapacity()) {
            throw new \InvalidArgumentException('Le nombre de places dépasse les limites du véhicule.');
        }

        $this->driver = $driver;
        $this->vehicle = $vehicle;
        $this->capacity = $capacity;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDriver(): Account
    {
        return $this->driver;
    }

    public function getVehicle(): Vehicle
    {
        return $this->vehicle;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function isCancelled(): bool
    {
        return $this->cancelled;
    }
}
