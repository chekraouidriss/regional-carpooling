<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201213500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des étapes ordonnées et tarifées';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE ride_stop (id INT AUTO_INCREMENT NOT NULL, ride_id INT NOT NULL, city_id INT NOT NULL, position SMALLINT NOT NULL, passing_at DATETIME NOT NULL, price_to_next INT NOT NULL, UNIQUE INDEX uniq_ride_stop_position (ride_id, position), INDEX idx_ride_stop_departure (city_id, passing_at), PRIMARY KEY (id), CONSTRAINT FK_STOP_RIDE FOREIGN KEY (ride_id) REFERENCES ride (id), CONSTRAINT FK_STOP_CITY FOREIGN KEY (city_id) REFERENCES city (id), CHECK (position >= 0), CHECK (price_to_next >= 0)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE ride_stop');
    }
}
