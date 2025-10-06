<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// @formatter:off
/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250903142632 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE log_entity CHANGE old_value old_value VARCHAR(2048) DEFAULT NULL, CHANGE new_value new_value VARCHAR(2048) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE log_entity CHANGE old_value old_value VARCHAR(255) DEFAULT NULL, CHANGE new_value new_value VARCHAR(255) DEFAULT NULL');
    }
}
// @formatter:on