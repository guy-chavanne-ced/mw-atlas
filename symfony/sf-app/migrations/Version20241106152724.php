<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241106152724 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE igor_course (id INT AUTO_INCREMENT NOT NULL, course_id INT DEFAULT NULL, igor_uid VARCHAR(255) NOT NULL, start_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', action_production_code VARCHAR(255) NOT NULL, group_number VARCHAR(255) NOT NULL, activity_type VARCHAR(255) DEFAULT NULL, contract_igor_uid VARCHAR(255) DEFAULT NULL, amendment_contract_number VARCHAR(255) DEFAULT NULL, teacher_name VARCHAR(255) DEFAULT NULL, course_module VARCHAR(255) DEFAULT NULL, usr VARCHAR(255) DEFAULT NULL, classroom_igor_uids VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_6C4B8984591CC992 (course_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE igor_course ADD CONSTRAINT FK_6C4B8984591CC992 FOREIGN KEY (course_id) REFERENCES course (id)');
        $this->addSql('ALTER TABLE course ADD igor_error LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE igor_course DROP FOREIGN KEY FK_6C4B8984591CC992');
        $this->addSql('DROP TABLE igor_course');
        $this->addSql('ALTER TABLE course DROP igor_error');
    }
}
