<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201213000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des trajets et de leur capacité offerte';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE ride (id INT AUTO_INCREMENT NOT NULL, driver_id INT NOT NULL, vehicle_id INT NOT NULL, capacity SMALLINT NOT NULL, cancelled TINYINT(1) NOT NULL, INDEX IDX_RIDE_DRIVER (driver_id), INDEX IDX_RIDE_VEHICLE (vehicle_id), PRIMARY KEY (id), CONSTRAINT FK_RIDE_DRIVER FOREIGN KEY (driver_id) REFERENCES account (id), CONSTRAINT FK_RIDE_VEHICLE FOREIGN KEY (vehicle_id) REFERENCES vehicle (id), CHECK (capacity > 0)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE ride');
    }
}
