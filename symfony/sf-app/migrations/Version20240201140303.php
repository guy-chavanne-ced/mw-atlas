<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240201140303 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE log_course_hp_sync (id INT AUTO_INCREMENT NOT NULL, course_id INT NOT NULL, log_course_igor_sync_id INT DEFAULT NULL, payload LONGTEXT DEFAULT NULL, action VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_77A496FB591CC992 (course_id), UNIQUE INDEX UNIQ_77A496FBB1CE0339 (log_course_igor_sync_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE log_course_igor_sync (id INT AUTO_INCREMENT NOT NULL, prev_log_id INT DEFAULT NULL, payload LONGTEXT DEFAULT NULL, action VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_success TINYINT(1) NOT NULL, response LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_7F41345195EA8F3D (prev_log_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE log_course_hp_sync ADD CONSTRAINT FK_77A496FB591CC992 FOREIGN KEY (course_id) REFERENCES course (id)');
        $this->addSql('ALTER TABLE log_course_hp_sync ADD CONSTRAINT FK_77A496FBB1CE0339 FOREIGN KEY (log_course_igor_sync_id) REFERENCES log_course_igor_sync (id)');
        $this->addSql('ALTER TABLE log_course_igor_sync ADD CONSTRAINT FK_7F41345195EA8F3D FOREIGN KEY (prev_log_id) REFERENCES log_course_igor_sync (id)');
        $this->addSql('ALTER TABLE course ADD last_log_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT FK_169E6FB96060DF5C FOREIGN KEY (last_log_id) REFERENCES log_course_hp_sync (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_169E6FB96060DF5C ON course (last_log_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB96060DF5C');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP FOREIGN KEY FK_77A496FB591CC992');
        $this->addSql('ALTER TABLE log_course_hp_sync DROP FOREIGN KEY FK_77A496FBB1CE0339');
        $this->addSql('ALTER TABLE log_course_igor_sync DROP FOREIGN KEY FK_7F41345195EA8F3D');
        $this->addSql('DROP TABLE log_course_hp_sync');
        $this->addSql('DROP TABLE log_course_igor_sync');
        $this->addSql('DROP INDEX UNIQ_169E6FB96060DF5C ON course');
        $this->addSql('ALTER TABLE course DROP last_log_id');
    }
}
