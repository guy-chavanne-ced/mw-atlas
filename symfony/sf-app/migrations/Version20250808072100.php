<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250808072100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add complementary_activity table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE complementary_activity
            (
                id INT AUTO_INCREMENT NOT NULL,
                contract_id INT NOT NULL,
                contract_line_id INT,
                action_production_id INT,
                type VARCHAR(255) NOT NULL,
                cost DECIMAL(10, 2) NOT NULL,
                quantity DECIMAL(6, 2) NOT NULL,
                application_date TIMESTAMP NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP NOT NULL,
                ypareo_uid INT NOT NULL,
                CONSTRAINT uniq_complementary_activity_ypareo_uid UNIQUE (ypareo_uid),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE complementary_activity ADD INDEX idx_complementary_activity_application_date (application_date);');
        $this->addSql('ALTER TABLE complementary_activity ADD CONSTRAINT fk_complementary_activity_contract_id FOREIGN KEY (contract_id) REFERENCES contract(id);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE complementary_activity DROP CONSTRAINT fk_complementary_activity_contract_id;');
        $this->addSql('ALTER TABLE complementary_activity DROP INDEX idx_complementary_activity_application_date;');
        $this->addSql('DROP TABLE complementary_activity;');
    }
}
