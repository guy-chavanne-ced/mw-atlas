<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250624150201 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Alter contract_line table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9E44F5D008;');
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9EAF5D55E1;');
        $this->addSql('ALTER TABLE contract_line DROP brand_id;');
        $this->addSql('ALTER TABLE contract_line DROP campus_id;');
        $this->addSql('ALTER TABLE contract_line DROP activity_code;');
        $this->addSql('ALTER TABLE contract_line DROP igor_created_by;');
        $this->addSql('ALTER TABLE contract_line DROP igor_created_at;');
        $this->addSql('ALTER TABLE contract_line DROP igor_updated_by;');
        $this->addSql('ALTER TABLE contract_line DROP igor_updated_at;');
        $this->addSql('DELETE FROM contract_line WHERE id > 0;');
        $this->addSql('ALTER TABLE contract_line ADD course_type_id INT NOT NULL AFTER action_production_id;');
        $this->addSql('ALTER TABLE contract_line ADD cost DECIMAL(10, 2) NOT NULL AFTER course_type_id;');
        $this->addSql('ALTER TABLE contract_line ADD ypareo_uid INT NOT NULL AFTER cost;');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contract_line DROP ypareo_uid;');
        $this->addSql('ALTER TABLE contract_line DROP cost;');
        $this->addSql('ALTER TABLE contract_line DROP course_type_id;');
        $this->addSql("ALTER TABLE contract_line ADD igor_updated_at DATETIME comment '(DC2Type:datetime_immutable)';");
        $this->addSql('ALTER TABLE contract_line ADD igor_updated_by VARCHAR(255);');
        $this->addSql("ALTER TABLE contract_line ADD igor_created_at DATETIME comment '(DC2Type:datetime_immutable)';");
        $this->addSql('ALTER TABLE contract_line ADD igor_created_by VARCHAR(255);');
        $this->addSql('ALTER TABLE contract_line ADD activity_code VARCHAR(255) AFTER action_production_id;');
        $this->addSql('ALTER TABLE contract_line ADD campus_id INT AFTER activity_code;');
        $this->addSql('ALTER TABLE contract_line ADD brand_id INT AFTER campus_id;');
        $this->addSql('ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9EAF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus(id);');
        $this->addSql('ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9E44F5D008 FOREIGN KEY (brand_id) REFERENCES brand(id);');
    }
}
