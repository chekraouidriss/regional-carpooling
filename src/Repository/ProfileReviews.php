<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\DBAL\Connection;

final readonly class ProfileReviews
{
    public function __construct(private Connection $connection)
    {
    }

    public function forAccount(int $id): array
    {
        $summary = $this->connection->fetchAssociative(
            'SELECT COUNT(*) AS count_reviews, AVG(rating) AS average_rating FROM review WHERE recipient_id = ?',
            [$id],
        );
        $reviews = $this->connection->fetchAllAssociative(
            'SELECT r.rating, r.comment, a.display_name FROM review r JOIN account a ON a.id = r.author_id
             WHERE r.recipient_id = ? ORDER BY r.id DESC LIMIT 50',
            [$id],
        );

        return [
            'count' => (int) $summary['count_reviews'],
            'average' => self::formatAverage($summary['average_rating'] === null ? null : (float) $summary['average_rating']),
            'reviews' => $reviews,
        ];
    }

    public static function formatAverage(?float $rating): ?string
    {
        return $rating === null ? null : number_format($rating, 1, ',', ' ');
    }
}
