<?php

declare(strict_types = 1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250729120041 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }
    
    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE student CHANGE study_mode study_mode VARCHAR(255) DEFAULT NULL, CHANGE cycle cycle VARCHAR(255) DEFAULT NULL
        SQL
        );
    }
    
    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE student CHANGE study_mode study_mode VARCHAR(255) NOT NULL, CHANGE cycle cycle VARCHAR(255) NOT NULL
        SQL
        );
    }
    
}