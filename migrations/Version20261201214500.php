<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201214500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des réservations et de leur paiement simulé';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE booking (id INT AUTO_INCREMENT NOT NULL, ride_id INT NOT NULL, passenger_id INT NOT NULL, departure_id INT NOT NULL, arrival_id INT NOT NULL, quantity SMALLINT NOT NULL, amount INT NOT NULL, status VARCHAR(25) NOT NULL, payment_status VARCHAR(12) NOT NULL, created_at DATETIME NOT NULL, cancelled_at DATETIME DEFAULT NULL, INDEX idx_booking_ride_status (ride_id, status), INDEX IDX_BOOKING_PASSENGER (passenger_id), INDEX IDX_BOOKING_DEPARTURE (departure_id), INDEX IDX_BOOKING_ARRIVAL (arrival_id), PRIMARY KEY (id), CONSTRAINT FK_BOOKING_RIDE FOREIGN KEY (ride_id) REFERENCES ride (id), CONSTRAINT FK_BOOKING_PASSENGER FOREIGN KEY (passenger_id) REFERENCES account (id), CONSTRAINT FK_BOOKING_DEPARTURE FOREIGN KEY (departure_id) REFERENCES ride_stop (id), CONSTRAINT FK_BOOKING_ARRIVAL FOREIGN KEY (arrival_id) REFERENCES ride_stop (id), CHECK (quantity > 0), CHECK (amount >= 0)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE booking');
    }
}
