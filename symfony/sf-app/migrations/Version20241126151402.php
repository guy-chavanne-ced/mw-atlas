<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241126151402 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE course_error (id INT AUTO_INCREMENT NOT NULL, course_id INT NOT NULL, error_id INT NOT NULL, INDEX IDX_B476BB99591CC992 (course_id), INDEX IDX_B476BB99836088D7 (error_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE error (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, solution LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE course_error ADD CONSTRAINT FK_B476BB99591CC992 FOREIGN KEY (course_id) REFERENCES course (id)');
        $this->addSql('ALTER TABLE course_error ADD CONSTRAINT FK_B476BB99836088D7 FOREIGN KEY (error_id) REFERENCES error (id)');
        $this->addSql('ALTER TABLE course DROP error, DROP error_log');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course_error DROP FOREIGN KEY FK_B476BB99591CC992');
        $this->addSql('ALTER TABLE course_error DROP FOREIGN KEY FK_B476BB99836088D7');
        $this->addSql('DROP TABLE course_error');
        $this->addSql('DROP TABLE error');
        $this->addSql('ALTER TABLE course ADD error TINYINT(1) DEFAULT 0 NOT NULL, ADD error_log VARCHAR(255) DEFAULT NULL');
    }
}
