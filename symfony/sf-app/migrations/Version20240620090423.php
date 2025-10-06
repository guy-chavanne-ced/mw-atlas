<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240620090423 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action_production ADD coordinator_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2AE7877946 FOREIGN KEY (coordinator_id) REFERENCES teacher (id)');
        $this->addSql('CREATE INDEX IDX_B04FDB2AE7877946 ON action_production (coordinator_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2AE7877946');
        $this->addSql('DROP INDEX IDX_B04FDB2AE7877946 ON action_production');
        $this->addSql('ALTER TABLE action_production DROP coordinator_id');
    }
}
