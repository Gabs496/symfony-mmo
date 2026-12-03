<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130174957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE scouting_scouted_by_component (id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\', game_object_id CHAR(36) DEFAULT NULL COMMENT \'(DC2Type:guid)\', scout_id VARCHAR(255) NOT NULL, scouted_at DOUBLE PRECISION NOT NULL, UNIQUE INDEX UNIQ_A049F99CF18B9729 (game_object_id), INDEX IDX_A049F99C486EE6BB (scout_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE scouting_scouted_by_component ADD CONSTRAINT FK_A049F99CF18B9729 FOREIGN KEY (game_object_id) REFERENCES core_game_object (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE map_object_spawn DROP max_availability');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE scouting_scouted_by_component DROP FOREIGN KEY FK_A049F99CF18B9729');
        $this->addSql('DROP TABLE scouting_scouted_by_component');
        $this->addSql('ALTER TABLE map_object_spawn ADD max_availability INT NOT NULL');
    }
}
