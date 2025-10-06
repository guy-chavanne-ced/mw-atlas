<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250613074546 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add ypareo columns on teacher';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE teacher ADD ypareo_uid INT DEFAULT NULL;');
        $this->addSql('ALTER TABLE teacher ADD in_ypareo TINYINT(1) DEFAULT 0 NOT NULL;');
        $this->addSql('ALTER TABLE teacher MODIFY igor360_uid VARCHAR(255);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE teacher DROP in_ypareo;');
        $this->addSql('ALTER TABLE teacher DROP ypareo_uid;');
        $this->addSql('ALTER TABLE teacher CHANGE igor360_uid VARCHAR(255) NOT NULL;');
    }
}
