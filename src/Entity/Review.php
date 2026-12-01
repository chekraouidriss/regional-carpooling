<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_review_booking_author', columns: ['booking_id', 'author_id'])]
#[ORM\Index(name: 'idx_review_author', columns: ['author_id'])]
#[ORM\Index(name: 'idx_review_recipient', columns: ['recipient_id'])]
class Review
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Booking $booking;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Account $author;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Account $recipient;

    #[ORM\Column(type: 'smallint')]
    private int $rating;

    #[ORM\Column(length: 500)]
    private string $comment;

    public function __construct(Booking $booking, Account $author, int $rating, string $comment, \DateTimeImmutable $now)
    {
        if ($booking->getStatus() !== Booking::CONFIRMED || $booking->getRide()->isCancelled() || $booking->getArrival()->getPassingAt() > $now) {
            throw new \DomainException('Un avis est possible seulement après votre portion confirmée.');
        }
        $driver = $booking->getRide()->getDriver();
        $passenger = $booking->getPassenger();
        if ($author !== $driver && $author !== $passenger) {
            throw new \DomainException('Seuls les participants peuvent déposer un avis.');
        }
        $comment = trim($comment);
        if ($rating < 1 || $rating > 5 || mb_strlen($comment) > 500) {
            throw new \DomainException('Indiquez une note de 1 à 5 et un commentaire de 500 caractères maximum.');
        }

        $this->booking = $booking;
        $this->author = $author;
        $this->recipient = $author === $driver ? $passenger : $driver;
        $this->rating = $rating;
        $this->comment = $comment;
    }

    public function getAuthor(): Account
    {
        return $this->author;
    }

    public function getRecipient(): Account
    {
        return $this->recipient;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getComment(): string
    {
        return $this->comment;
    }
}
