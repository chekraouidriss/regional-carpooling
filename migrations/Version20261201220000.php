<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201220000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des avis mutuels après une réservation';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE review (id INT AUTO_INCREMENT NOT NULL, booking_id INT NOT NULL, author_id INT NOT NULL, recipient_id INT NOT NULL, rating SMALLINT NOT NULL, comment VARCHAR(500) NOT NULL, UNIQUE INDEX uniq_review_booking_author (booking_id, author_id), INDEX idx_review_author (author_id), INDEX idx_review_recipient (recipient_id), PRIMARY KEY (id), CONSTRAINT FK_REVIEW_BOOKING FOREIGN KEY (booking_id) REFERENCES booking (id), CONSTRAINT FK_REVIEW_AUTHOR FOREIGN KEY (author_id) REFERENCES account (id), CONSTRAINT FK_REVIEW_RECIPIENT FOREIGN KEY (recipient_id) REFERENCES account (id), CHECK (rating BETWEEN 1 AND 5)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE review');
    }
}
