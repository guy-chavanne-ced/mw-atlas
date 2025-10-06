<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// @formatter:off
/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250708082437 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add study_mode column on student table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE student ADD study_mode VARCHAR(255) NOT NULL, ADD track VARCHAR(255) DEFAULT NULL, ADD cycle VARCHAR(255) NOT NULL, ADD disability TINYINT(1) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE student DROP study_mode, DROP track, DROP cycle, DROP disability');
    }
}
