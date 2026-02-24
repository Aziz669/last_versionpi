<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Ajout du champ image pour les posts (VichUploaderBundle)
 */
final class Version20260213220000_add_poste_image extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add image_name column to poste table for VichUploaderBundle';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste ADD image_name VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste DROP image_name');
    }
}
