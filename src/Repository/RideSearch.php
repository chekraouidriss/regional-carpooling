<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\DBAL\Connection;

final readonly class RideSearch
{
    public function __construct(private Connection $connection)
    {
    }

    /** @return array{\DateTimeImmutable, \DateTimeImmutable} */
    public static function localDay(string $date): array
    {
        $start = \DateTimeImmutable::createFromFormat('!Y-m-d', $date, new \DateTimeZone('Africa/Casablanca'));
        if (!$start || $start->format('Y-m-d') !== $date) {
            throw new \InvalidArgumentException('Indiquez une date de départ valide.');
        }
        $utc = new \DateTimeZone('UTC');

        return [$start->setTimezone($utc), $start->modify('+1 day')->setTimezone($utc)];
    }

    public function find(int $from, int $to, string $date): array
    {
        [$start, $end] = self::localDay($date);

        return $this->connection->fetchAllAssociative(
            'SELECT r.id, c1.name AS departure, c2.name AS arrival, s1.passing_at AS departure_time,
                    s2.passing_at AS arrival_time, s1.id AS departure_id, s2.id AS arrival_id,
                    a.id AS driver_id, a.display_name AS driver, r.capacity,
                    (SELECT SUM(seg.price_to_next) FROM ride_stop seg
                     WHERE seg.ride_id = r.id AND seg.position >= s1.position AND seg.position < s2.position) AS unit_price
             FROM ride_stop s1 JOIN ride_stop s2 ON s2.ride_id = s1.ride_id AND s2.position > s1.position
             JOIN ride r ON r.id = s1.ride_id
             JOIN account a ON a.id = r.driver_id
             JOIN city c1 ON c1.id = s1.city_id JOIN city c2 ON c2.id = s2.city_id
             WHERE s1.city_id = :departure AND s2.city_id = :arrival AND r.cancelled = 0
               AND s1.passing_at >= :start AND s1.passing_at < :end AND s1.passing_at > UTC_TIMESTAMP()
             ORDER BY s1.passing_at, r.id, s1.position, s2.position LIMIT 50',
            [
                'departure' => $from,
                'arrival' => $to,
                'start' => $start->format('Y-m-d H:i:s'),
                'end' => $end->format('Y-m-d H:i:s'),
            ],
        );
    }
}
