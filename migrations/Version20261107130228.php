<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261107130228 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Persist equipment target slot and equipped slot/owner';
    }

    public function up(Schema $schema): void
    {
        // Map the equipment slot data (it was never persisted)
        $this->addSql('ALTER TABLE equipment_component ADD target_slot VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE equipped_component ADD equipment_set_id VARCHAR(255) NOT NULL, ADD slot VARCHAR(255) NOT NULL');
        $this->addSql('CREATE INDEX IDX_F1C40616B7757258AC0E2067 ON equipped_component (equipment_set_id, slot)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX IDX_F1C40616B7757258AC0E2067 ON equipped_component');
        $this->addSql('ALTER TABLE equipped_component DROP equipment_set_id, DROP slot');
        $this->addSql('ALTER TABLE equipment_component DROP target_slot');
    }
}
