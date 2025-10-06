<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240220124441 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course ADD last_log_course_hp_sync_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT FK_169E6FB91BFFD012 FOREIGN KEY (last_log_course_hp_sync_id) REFERENCES log_course_hp_sync (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_169E6FB91BFFD012 ON course (last_log_course_hp_sync_id)');
        $this->addSql('ALTER TABLE log_course_hp_sync ADD last_log_course_igor_sync_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE log_course_hp_sync ADD CONSTRAINT FK_77A496FB626119F5 FOREIGN KEY (last_log_course_igor_sync_id) REFERENCES log_course_igor_sync (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_77A496FB626119F5 ON log_course_hp_sync (last_log_course_igor_sync_id)');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c2cb944f1a TO IDX_BA7B1805CB944F1A');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c241807e1d TO IDX_BA7B180541807E1D');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c2e734cd64 TO IDX_BA7B1805E734CD64');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c2139df194 TO IDX_BA7B1805139DF194');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c26278d5a8 TO IDX_BA7B18056278D5A8');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c2e7675c86 TO IDX_BA7B1805E7675C86');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c2591cc992 TO IDX_BA7B1805591CC992');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_5c79f5c22d63f53d TO IDX_BA7B18052D63F53D');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB91BFFD012');
        $this->addSql('DROP INDEX UNIQ_169E6FB91BFFD012 ON course');
        $this->addSql('ALTER TABLE course DROP last_log_course_hp_sync_id');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP FOREIGN KEY FK_77A496FB626119F5');
        $this->addSql('DROP INDEX UNIQ_77A496FB626119F5 ON log_course_hp_sync');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP last_log_course_igor_sync_id');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b180541807e1d TO IDX_5C79F5C241807E1D');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b1805cb944f1a TO IDX_5C79F5C2CB944F1A');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b1805e734cd64 TO IDX_5C79F5C2E734CD64');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b18052d63f53d TO IDX_5C79F5C22D63F53D');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b1805591cc992 TO IDX_5C79F5C2591CC992');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b1805e7675c86 TO IDX_5C79F5C2E7675C86');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b18056278d5a8 TO IDX_5C79F5C26278D5A8');
        $this->addSql('ALTER TABLE log_hp_soap RENAME INDEX idx_ba7b1805139df194 TO IDX_5C79F5C2139DF194');
    }
}
