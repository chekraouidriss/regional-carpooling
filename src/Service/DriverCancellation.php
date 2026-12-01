<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Booking;
use Doctrine\DBAL\Connection;

final readonly class DriverCancellation
{
    public function __construct(private Connection $connection)
    {
    }

    public static function mayCancel(?\DateTimeImmutable $firstStop, \DateTimeImmutable $now): bool
    {
        return $firstStop !== null && $now < $firstStop;
    }

    public function cancel(int $rideId, int $driverId): void
    {
        $this->connection->transactional(function (Connection $db) use ($rideId, $driverId): void {
            $ride = $db->fetchAssociative('SELECT driver_id, cancelled FROM ride WHERE id = ? FOR UPDATE', [$rideId]);
            if (!$ride || (int) $ride['driver_id'] !== $driverId) {
                throw new \DomainException('Trajet introuvable.');
            }
            if ((int) $ride['cancelled'] === 1) {
                return;
            }

            $firstStop = $db->fetchOne('SELECT passing_at FROM ride_stop WHERE ride_id = ? ORDER BY position LIMIT 1', [$rideId]);
            $utc = new \DateTimeZone('UTC');
            $now = new \DateTimeImmutable('now', $utc);
            if (!self::mayCancel($firstStop === false ? null : new \DateTimeImmutable($firstStop, $utc), $now)) {
                throw new \DomainException('Le trajet a déjà commencé ou ne possède aucune étape.');
            }

            $db->update('ride', ['cancelled' => 1], ['id' => $rideId]);
            $db->update('booking', [
                'status' => Booking::CANCELLED_BY_DRIVER,
                'payment_status' => 'refunded',
                'cancelled_at' => $now->format('Y-m-d H:i:s'),
            ], ['ride_id' => $rideId, 'status' => Booking::CONFIRMED]);
        });
    }
}
