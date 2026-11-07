<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261107130358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Equipment stats stored as json_document';
    }

    public function up(Schema $schema): void
    {
        // stats as json_document, so the stat classes survive a reload
        $this->addSql('ALTER TABLE equipment_component CHANGE stats stats JSON NOT NULL COMMENT \'(DC2Type:json_document)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE equipment_component CHANGE stats stats JSON NOT NULL');
    }
}
