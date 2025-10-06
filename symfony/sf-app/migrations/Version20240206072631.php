<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240206072631 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contractap RENAME INDEX idx_9d1c9a272576e0fd TO IDX_33F69E4D2576E0FD');
        $this->addSql('ALTER TABLE contractap RENAME INDEX idx_9d1c9a27d7344663 TO IDX_33F69E4DD7344663');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB96060DF5C');
        $this->addSql('DROP INDEX UNIQ_169E6FB96060DF5C ON course');
        $this->addSql('ALTER TABLE course DROP last_log_id');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP FOREIGN KEY FK_77A496FBB1CE0339');
        $this->addSql('DROP INDEX UNIQ_77A496FBB1CE0339 ON log_course_hp_sync');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP log_course_igor_sync_id');
        $this->addSql('ALTER TABLE log_course_igor_sync DROP FOREIGN KEY FK_7F41345195EA8F3D');
        $this->addSql('DROP INDEX UNIQ_7F41345195EA8F3D ON log_course_igor_sync');
        $this->addSql('ALTER TABLE log_course_igor_sync ADD log_course_hp_sync_id INT NOT NULL, DROP prev_log_id');
        $this->addSql(
            'ALTER TABLE log_course_igor_sync ADD CONSTRAINT FK_7F4134512970131B FOREIGN KEY (log_course_hp_sync_id) REFERENCES log_course_hp_sync (id)'
        );
        $this->addSql('CREATE INDEX IDX_7F4134512970131B ON log_course_igor_sync (log_course_hp_sync_id)');
        $this->addSql('ALTER TABLE studentpromotion RENAME INDEX idx_dea7f689cb944f1a TO IDX_5C56742ACB944F1A');
        $this->addSql('ALTER TABLE studentpromotion RENAME INDEX idx_dea7f6894a9a1217 TO IDX_5C56742A4A9A1217');
        $this->addSql('ALTER TABLE studenttd RENAME INDEX idx_67d34384cb944f1a TO IDX_F2576726CB944F1A');
        $this->addSql('ALTER TABLE studenttd RENAME INDEX idx_67d343844a9a1217 TO IDX_F25767264A9A1217');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contractap RENAME INDEX idx_33f69e4d2576e0fd TO IDX_9D1C9A272576E0FD');
        $this->addSql('ALTER TABLE contractap RENAME INDEX idx_33f69e4dd7344663 TO IDX_9D1C9A27D7344663');
        $this->addSql('ALTER TABLE course ADD last_log_id INT DEFAULT NULL');
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB96060DF5C FOREIGN KEY (last_log_id) REFERENCES log_course_hp_sync (id) ON UPDATE NO ACTION ON DELETE NO ACTION'
        );
        $this->addSql('CREATE UNIQUE INDEX UNIQ_169E6FB96060DF5C ON course (last_log_id)');
        $this->addSql('ALTER TABLE log_course_hp_sync ADD log_course_igor_sync_id INT DEFAULT NULL');
        $this->addSql(
            'ALTER TABLE log_course_hp_sync ADD CONSTRAINT FK_77A496FBB1CE0339 FOREIGN KEY (log_course_igor_sync_id) REFERENCES log_course_igor_sync (id) ON UPDATE NO ACTION ON DELETE NO ACTION'
        );
        $this->addSql('CREATE UNIQUE INDEX UNIQ_77A496FBB1CE0339 ON log_course_hp_sync (log_course_igor_sync_id)');
        $this->addSql('ALTER TABLE log_course_igor_sync DROP FOREIGN KEY FK_7F4134512970131B');
        $this->addSql('DROP INDEX IDX_7F4134512970131B ON log_course_igor_sync');
        $this->addSql('ALTER TABLE log_course_igor_sync ADD prev_log_id INT DEFAULT NULL, DROP log_course_hp_sync_id');
        $this->addSql(
            'ALTER TABLE log_course_igor_sync ADD CONSTRAINT FK_7F41345195EA8F3D FOREIGN KEY (prev_log_id) REFERENCES log_course_igor_sync (id) ON UPDATE NO ACTION ON DELETE NO ACTION'
        );
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7F41345195EA8F3D ON log_course_igor_sync (prev_log_id)');
        $this->addSql('ALTER TABLE studentpromotion RENAME INDEX idx_5c56742acb944f1a TO IDX_DEA7F689CB944F1A');
        $this->addSql('ALTER TABLE studentpromotion RENAME INDEX idx_5c56742a4a9a1217 TO IDX_DEA7F6894A9A1217');
        $this->addSql('ALTER TABLE studenttd RENAME INDEX idx_f2576726cb944f1a TO IDX_67D34384CB944F1A');
        $this->addSql('ALTER TABLE studenttd RENAME INDEX idx_f25767264a9a1217 TO IDX_67D343844A9A1217');
    }
}
