<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250620130334 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Alter contract table for ypareo synchronization';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE contract_status
            (
                id INT AUTO_INCREMENT NOT NULL,
                label VARCHAR(50) NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE contract DROP status;');
        $this->addSql('ALTER TABLE contract DROP closed_at;');
        $this->addSql('ALTER TABLE contract DROP igor_created_at;');
        $this->addSql('ALTER TABLE contract DROP igor_created_by;');
        $this->addSql('ALTER TABLE contract DROP igor_updated_at;');
        $this->addSql('ALTER TABLE contract DROP igor_updated_by;');
        $this->addSql('ALTER TABLE contract DROP standard_contract;');
        $this->addSql('ALTER TABLE contract ADD ypareo_uid INT;');
        $this->addSql('ALTER TABLE contract ADD contract_status_id INT;');
        $this->addSql('ALTER TABLE contract DROP igor_uid;');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT fk_contract_contract_status_id FOREIGN KEY (contract_status_id) REFERENCES contract_status(id);');
        $this->addSql("INSERT INTO contract_status(id, label) VALUES (1, 'to sign'), (2, 'signed');");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY fk_contract_contract_status_id;');
        $this->addSql('ALTER TABLE contract ADD igor_uid VARCHAR(255) NOT NULL;');
        $this->addSql('ALTER TABLE contract DROP contract_status_id;');
        $this->addSql('ALTER TABLE contract DROP ypareo_uid;');
        $this->addSql('ALTER TABLE contract ADD standard_contract VARCHAR(255);');
        $this->addSql('ALTER TABLE contract ADD igor_updated_by VARCHAR(255);');
        $this->addSql("ALTER TABLE contract ADD igor_updated_at DATETIME comment '(DC2Type:datetime_immutable)';");
        $this->addSql('ALTER TABLE contract ADD igor_created_by VARCHAR(255);');
        $this->addSql("ALTER TABLE contract ADD igor_created_at DATETIME comment '(DC2Type:datetime_immutable)';");
        $this->addSql("ALTER TABLE contract ADD closed_at DATETIME comment '(DC2Type:datetime_immutable)';");
        $this->addSql('ALTER TABLE contract ADD status VARCHAR(255);');
        $this->addSql('DROP TABLE contract_status;');
    }
}
