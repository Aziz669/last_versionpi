<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260214000000_add_poste_categorie extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add categorie column to poste table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste ADD categorie VARCHAR(50) DEFAULT NULL');
        $this->addSql("UPDATE poste SET categorie = 'Actualité' WHERE categorie IS NULL");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste DROP categorie');
    }
}
