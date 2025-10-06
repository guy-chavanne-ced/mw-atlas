<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250618143121 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create standard_contract table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE standard_contract 
            (
                id INT AUTO_INCREMENT NOT NULL, 
                ypareo_uid INT NOT NULL, 
                label VARCHAR(50) NOT NULL, 
                is_enabled TINYINT NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE standard_contract ADD INDEX idx_standard_contract_ypareo_uid (ypareo_uid);');
        $this->addSql('ALTER TABLE standard_contract ADD UNIQUE uniq_standard_contract_label (label);');
        $this->addSql('ALTER TABLE contract ADD standard_contract_id INT;');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT fk_contract_standard_contract_id FOREIGN KEY (standard_contract_id) REFERENCES standard_contract(id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY fk_contract_standard_contract_id;');
        $this->addSql('ALTER TABLE contract DROP standard_contract_id;');
        $this->addSql('ALTER TABLE standard_contract DROP INDEX uniq_standard_contract_label;');
        $this->addSql('ALTER TABLE standard_contract DROP INDEX idx_standard_contract_ypareo_uid;');
        $this->addSql('DROP TABLE standard_contract;');
    }
}
