<?php

// @formatter:off
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250709103619 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add 360 URLs on Student and Teacher';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE student ADD planning_url VARCHAR(2048) DEFAULT NULL, ADD survey_url VARCHAR(2048) DEFAULT NULL, ADD agreement_url VARCHAR(2048) DEFAULT NULL, ADD certificate_url VARCHAR(2048) DEFAULT NULL, ADD absence_url VARCHAR(2048) DEFAULT NULL');
        $this->addSql('ALTER TABLE teacher ADD planning_url VARCHAR(2048) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE student DROP planning_url, DROP survey_url, DROP agreement_url, DROP certificate_url, DROP absence_url');
        $this->addSql('ALTER TABLE teacher DROP planning_url');
    }
}
// @formatter:on