<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250411153524 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE training_period (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(100) NOT NULL, code VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, track VARCHAR(255) NOT NULL, cycle VARCHAR(255) NOT NULL, in_igor TINYINT(1) DEFAULT 1 NOT NULL, UNIQUE INDEX UNIQ_F654D9A1A193D852 (igor_uid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE action_production ADD training_period_id INT DEFAULT NULL, DROP pf_code');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2A8207192A FOREIGN KEY (training_period_id) REFERENCES training_period (id)');
        $this->addSql('CREATE INDEX IDX_B04FDB2A8207192A ON action_production (training_period_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2A8207192A');
        $this->addSql('DROP TABLE training_period');
        $this->addSql('DROP INDEX IDX_B04FDB2A8207192A ON action_production');
        $this->addSql('ALTER TABLE action_production ADD pf_code VARCHAR(100) DEFAULT NULL, DROP training_period_id');
    }
}
