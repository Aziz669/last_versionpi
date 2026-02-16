<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Publication programmée : date_publication passe de DATE à DATETIME.
 */
final class Version20260213180000_date_publication_datetime extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Change poste.date_publication from DATE to DATETIME for scheduled publication';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste MODIFY date_publication DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE poste MODIFY date_publication DATE NOT NULL');
    }
}
