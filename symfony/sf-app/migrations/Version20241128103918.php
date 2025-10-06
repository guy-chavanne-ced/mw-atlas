<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241128103918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contractap DROP FOREIGN KEY FK_9D1C9A272576E0FD');
        $this->addSql('ALTER TABLE contractap DROP FOREIGN KEY FK_9D1C9A27D7344663');
        $this->addSql('DROP TABLE contractap');
        $this->addSql('DROP TABLE training_period');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contractap (contract_id INT NOT NULL, action_production_id INT NOT NULL, INDEX IDX_33F69E4D2576E0FD (contract_id), INDEX IDX_33F69E4DD7344663 (action_production_id), PRIMARY KEY(contract_id, action_production_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE training_period (id INT AUTO_INCREMENT NOT NULL, hp_code VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_uid VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_code VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_certificate_name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_billing_name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, start_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A272576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A27D7344663 FOREIGN KEY (action_production_id) REFERENCES action_production (id) ON UPDATE NO ACTION ON DELETE CASCADE');
    }
}
