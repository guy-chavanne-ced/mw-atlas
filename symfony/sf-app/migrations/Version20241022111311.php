<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241022111311 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract ADD closed_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE contract ADD igor_created_by VARCHAR(255) DEFAULT NULL, ADD igor_created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD igor_updated_by VARCHAR(255) DEFAULT NULL, ADD igor_updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE contract_line ADD igor_created_by VARCHAR(255) DEFAULT NULL, ADD igor_created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD igor_updated_by VARCHAR(255) DEFAULT NULL, ADD igor_updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP closed_at');
        $this->addSql('ALTER TABLE contract DROP igor_created_by, DROP igor_created_at, DROP igor_updated_by, DROP igor_updated_at');
        $this->addSql('ALTER TABLE contract_line DROP igor_created_by, DROP igor_created_at, DROP igor_updated_by, DROP igor_updated_at');
    }
}
