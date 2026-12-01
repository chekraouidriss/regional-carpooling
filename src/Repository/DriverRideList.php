<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\Ride;
use App\Entity\RideStop;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DriverRideList
{
    public function __construct(private EntityManagerInterface $manager)
    {
    }

    public function forDriver(Account $driver): array
    {
        $result = [];
        foreach ($this->manager->getRepository(Ride::class)->findBy(['driver' => $driver], ['id' => 'DESC'], 50) as $ride) {
            $stops = $this->manager->getRepository(RideStop::class)->findBy(['ride' => $ride], ['position' => 'ASC']);
            $last = $stops[array_key_last($stops)] ?? null;
            $result[] = [
                'ride' => $ride,
                'stops' => $stops,
                'bookings' => $this->manager->getRepository(Booking::class)->findBy(['ride' => $ride], ['id' => 'ASC']),
                'state' => self::state($ride, $last, new \DateTimeImmutable()),
            ];
        }

        return $result;
    }

    public static function state(Ride $ride, ?RideStop $last, \DateTimeImmutable $now): string
    {
        if ($ride->isCancelled()) {
            return 'Annulé';
        }

        return $last && $last->getPassingAt() <= $now ? 'Terminé' : 'Publié';
    }
}
