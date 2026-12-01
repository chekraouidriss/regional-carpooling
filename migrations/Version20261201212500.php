<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201212500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des véhicules liés à leur propriétaire';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE vehicle (id INT AUTO_INCREMENT NOT NULL, owner_id INT NOT NULL, label VARCHAR(100) NOT NULL, capacity SMALLINT NOT NULL, INDEX IDX_1B80E1907E3C61F9 (owner_id), PRIMARY KEY (id), CONSTRAINT FK_1B80E1907E3C61F9 FOREIGN KEY (owner_id) REFERENCES account (id), CHECK (capacity > 0)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE vehicle');
    }
}
