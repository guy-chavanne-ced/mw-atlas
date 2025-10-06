<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240725134544 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX hpUid_idx ON course_module (hp_uid)');
        $this->addSql('CREATE INDEX shortUniqKey_idx ON course (short_uniq_key, to_igor_delete)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX hpUid_idx ON course_module');
        $this->addSql('DROP INDEX shortUniqKey_idx ON course');
    }
}
