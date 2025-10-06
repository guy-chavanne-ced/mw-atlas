<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240503150825 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX code_idx ON action_production');
        $this->addSql('CREATE INDEX code_idx ON action_production (action_production_code)');
        $this->addSql('ALTER TABLE logs_commands ADD result LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX code_idx ON action_production');
        $this->addSql('CREATE INDEX code_idx ON action_production (igor_uid)');
        $this->addSql('ALTER TABLE logs_commands DROP result');
    }
}
