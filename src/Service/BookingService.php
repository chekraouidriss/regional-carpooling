<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Booking;
use Doctrine\DBAL\Connection;

final readonly class BookingService
{
    public function __construct(private Connection $connection)
    {
    }

    /** @param list<array{position: int, price_to_next: int, occupied: int}> $segments */
    public static function quote(int $capacity, int $quantity, array $segments): int
    {
        if ($quantity < 1 || $quantity > $capacity || $segments === []) {
            throw new \DomainException('La quantité demandée est invalide.');
        }

        $unitPrice = 0;
        foreach ($segments as $segment) {
            if ($segment['occupied'] + $quantity > $capacity) {
                throw new \DomainException('La portion ne dispose plus d’assez de places.');
            }
            $unitPrice += $segment['price_to_next'];
        }

        return $unitPrice * $quantity;
    }

    public function reserve(int $rideId, int $passengerId, int $departureId, int $arrivalId, int $quantity): int
    {
        return $this->connection->transactional(function (Connection $db) use ($rideId, $passengerId, $departureId, $arrivalId, $quantity): int {
            $ride = $db->fetchAssociative(
                'SELECT driver_id, capacity, cancelled FROM ride WHERE id = ? FOR UPDATE',
                [$rideId],
            );
            if (!$ride || (int) $ride['cancelled'] !== 0 || (int) $ride['driver_id'] === $passengerId) {
                throw new \DomainException('Ce trajet ne peut pas être réservé.');
            }

            $range = $db->fetchAssociative(
                'SELECT d.position AS start_position, a.position AS end_position
                 FROM ride_stop d JOIN ride_stop a ON a.ride_id = d.ride_id AND a.position > d.position
                 WHERE d.ride_id = ? AND d.id = ? AND a.id = ? AND d.passing_at > UTC_TIMESTAMP()',
                [$rideId, $departureId, $arrivalId],
            );
            if (!$range) {
                throw new \DomainException('Cette portion est invalide ou déjà partie.');
            }

            $start = (int) $range['start_position'];
            $end = (int) $range['end_position'];
            $segments = $db->fetchAllAssociative(
                'SELECT s.position, s.price_to_next, COALESCE(SUM(b.quantity), 0) AS occupied
                 FROM ride_stop s LEFT JOIN (
                    booking b JOIN ride_stop d ON d.id = b.departure_id
                              JOIN ride_stop a ON a.id = b.arrival_id
                 ) ON b.ride_id = s.ride_id AND b.status = ? AND d.position <= s.position AND a.position > s.position
                 WHERE s.ride_id = ? AND s.position >= ? AND s.position < ?
                 GROUP BY s.id, s.position, s.price_to_next',
                [Booking::CONFIRMED, $rideId, $start, $end],
            );
            $overlap = $db->fetchOne(
                'SELECT b.id FROM booking b JOIN ride_stop d ON d.id = b.departure_id
                 JOIN ride_stop a ON a.id = b.arrival_id WHERE b.ride_id = ? AND b.passenger_id = ?
                 AND b.status = ? AND d.position < ? AND a.position > ? LIMIT 1',
                [$rideId, $passengerId, Booking::CONFIRMED, $end, $start],
            );
            if ($overlap !== false) {
                throw new \DomainException('Vous avez déjà une réservation sur cette portion.');
            }

            $amount = self::quote((int) $ride['capacity'], $quantity, $segments);
            $db->insert('booking', [
                'ride_id' => $rideId,
                'passenger_id' => $passengerId,
                'departure_id' => $departureId,
                'arrival_id' => $arrivalId,
                'quantity' => $quantity,
                'amount' => $amount,
                'status' => Booking::CONFIRMED,
                'payment_status' => 'simulated',
                'created_at' => gmdate('Y-m-d H:i:s'),
            ]);

            return (int) $db->lastInsertId();
        });
    }
}
