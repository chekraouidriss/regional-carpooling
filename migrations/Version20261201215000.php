<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201215000 extends AbstractMigration
{
    private const INDEXES = [
        ['vehicle', 'IDX_1B80E1907E3C61F9', 'IDX_1B80E4867E3C61F9'],
        ['ride', 'IDX_RIDE_DRIVER', 'IDX_9B3D7CD0C3423909'],
        ['ride', 'IDX_RIDE_VEHICLE', 'IDX_9B3D7CD0545317D1'],
        ['city', 'UNIQ_2D5B0234_5E237E06', 'UNIQ_2D5B02345E237E06'],
        ['booking', 'IDX_BOOKING_PASSENGER', 'IDX_E00CEDDE4502E565'],
        ['booking', 'IDX_BOOKING_DEPARTURE', 'IDX_E00CEDDE7704ED06'],
        ['booking', 'IDX_BOOKING_ARRIVAL', 'IDX_E00CEDDE62789708'],
    ];

    public function getDescription(): string
    {
        return 'Alignement des noms d’index MySQL sur les métadonnées Doctrine';
    }

    public function up(Schema $schema): void
    {
        foreach (self::INDEXES as [$table, $before, $after]) {
            $this->addSql(sprintf('ALTER TABLE %s RENAME INDEX %s TO %s', $table, $before, $after));
        }
    }

    public function down(Schema $schema): void
    {
        foreach (self::INDEXES as [$table, $before, $after]) {
            $this->addSql(sprintf('ALTER TABLE %s RENAME INDEX %s TO %s', $table, $after, $before));
        }
    }
}
