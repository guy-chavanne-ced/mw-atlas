<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240322134750 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE accounting_establishment (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(50) DEFAULT NULL, igor_name VARCHAR(50) DEFAULT NULL, is_asso TINYINT(1) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contract ADD accounting_establishment_id INT DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE updated_at updated_at DATETIME NOT NULL, CHANGE accounting_establishment accounting_establishment_label VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F2859BEE40621 FOREIGN KEY (accounting_establishment_id) REFERENCES accounting_establishment (id)');
        $this->addSql('CREATE INDEX IDX_E98F2859BEE40621 ON contract (accounting_establishment_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F2859BEE40621');
        $this->addSql('DROP TABLE accounting_establishment');
        $this->addSql('DROP INDEX IDX_E98F2859BEE40621 ON contract');
        $this->addSql('ALTER TABLE contract DROP accounting_establishment_id, CHANGE created_at created_at DATETIME DEFAULT \'2024-03-12 10:28:00\' NOT NULL, CHANGE updated_at updated_at DATETIME DEFAULT \'2024-03-12 10:28:00\' NOT NULL, CHANGE accounting_establishment_label accounting_establishment VARCHAR(255) DEFAULT NULL');
    }
}
