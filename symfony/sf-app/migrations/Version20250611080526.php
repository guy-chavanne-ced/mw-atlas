<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250611080526 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add teams link fields';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course ADD teams_link TEXT DEFAULT NULL;');
        $this->addSql('ALTER TABLE course ADD teams_meeting_id VARCHAR(255) DEFAULT NULL;');
        $this->addSql('ALTER TABLE course ADD teams_sent_date TIMESTAMP DEFAULT NULL;');
        $this->addSql('ALTER TABLE course ADD teams_link_to_update TINYINT(1) DEFAULT 0;');
        $this->addSql('ALTER TABLE course ADD teams_status VARCHAR(100) DEFAULT NULL;');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course DROP teams_status;');
        $this->addSql('ALTER TABLE course DROP teams_link_to_update;');
        $this->addSql('ALTER TABLE course DROP teams_sent_date;');
        $this->addSql('ALTER TABLE course DROP teams_meeting_id;');
        $this->addSql('ALTER TABLE course DROP teams_link;');
    }
}
