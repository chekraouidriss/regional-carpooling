<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Booking;
use Doctrine\DBAL\Connection;

final readonly class PassengerCancellation
{
    public function __construct(private Connection $connection)
    {
    }

    public static function mayCancel(string $status, \DateTimeImmutable $departure, \DateTimeImmutable $now): bool
    {
        return $status === Booking::CONFIRMED && $now < $departure;
    }

    public function cancel(int $bookingId, int $passengerId): void
    {
        $rideId = $this->connection->fetchOne(
            'SELECT ride_id FROM booking WHERE id = ? AND passenger_id = ?',
            [$bookingId, $passengerId],
        );
        if ($rideId === false) {
            throw new \DomainException('Réservation introuvable.');
        }

        $this->connection->transactional(function (Connection $db) use ($rideId, $bookingId, $passengerId): void {
            $db->fetchOne('SELECT id FROM ride WHERE id = ? FOR UPDATE', [$rideId]);
            $booking = $db->fetchAssociative(
                'SELECT b.status, d.passing_at FROM booking b JOIN ride_stop d ON d.id = b.departure_id
                 WHERE b.id = ? AND b.passenger_id = ?',
                [$bookingId, $passengerId],
            );
            if ($booking['status'] !== Booking::CONFIRMED) {
                return;
            }
            $utc = new \DateTimeZone('UTC');
            $now = new \DateTimeImmutable('now', $utc);
            if (!self::mayCancel($booking['status'], new \DateTimeImmutable($booking['passing_at'], $utc), $now)) {
                throw new \DomainException('L’heure de départ de votre portion est passée.');
            }
            $db->update('booking', [
                'status' => Booking::CANCELLED_BY_PASSENGER,
                'payment_status' => 'refunded',
                'cancelled_at' => $now->format('Y-m-d H:i:s'),
            ], ['id' => $bookingId]);
        });
    }
}
