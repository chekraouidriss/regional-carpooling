<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Vehicle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Account $owner;

    #[ORM\Column(length: 100)]
    private string $label;

    #[ORM\Column(type: 'smallint')]
    private int $capacity;

    public function __construct(Account $owner, string $label, int $capacity)
    {
        $label = trim($label);
        if ($label === '' || mb_strlen($label) > 100 || $capacity < 1 || $capacity > 32767) {
            throw new \InvalidArgumentException('Indiquez un libellé et une capacité valides.');
        }

        $this->owner = $owner;
        $this->label = $label;
        $this->capacity = $capacity;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): Account
    {
        return $this->owner;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }
}
