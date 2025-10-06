<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250617084406 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add ypareo columns on accounting_establishment';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounting_establishment ADD ypareo_uid INT DEFAULT NULL;');
        $this->addSql('ALTER TABLE accounting_establishment ADD in_ypareo TINYINT(1) DEFAULT 0 NOT NULL;');
        $this->addSql('ALTER TABLE accounting_establishment RENAME COLUMN igor_name TO name;');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounting_establishment RENAME COLUMN name TO igor_name;');
        $this->addSql('ALTER TABLE accounting_establishment DROP in_ypareo;');
        $this->addSql('ALTER TABLE accounting_establishment DROP ypareo_uid;');
    }
}
