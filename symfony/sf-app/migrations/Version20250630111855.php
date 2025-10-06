<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250630111855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create table teacher_class_group';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE teacher_class_group (
            id INT AUTO_INCREMENT NOT NULL,
            teacher_id INT NOT NULL,
            class_group_id INT NOT NULL,
            year_id INT NOT NULL,
            PRIMARY KEY(id)
        );');
        $this->addSql('ALTER TABLE teacher_class_group ADD CONSTRAINT fk_teacher_class_group_teacher_id FOREIGN KEY (teacher_id) REFERENCES teacher (id);');
        $this->addSql('ALTER TABLE teacher_class_group ADD CONSTRAINT fk_teacher_class_group_class_group_id FOREIGN KEY (class_group_id) REFERENCES class_group (id);');
        $this->addSql('ALTER TABLE teacher_class_group ADD CONSTRAINT fk_teacher_class_group_year_id FOREIGN KEY (year_id) REFERENCES year (id);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE teacher_class_group DROP FOREIGN KEY fk_teacher_class_group_year_id');
        $this->addSql('ALTER TABLE teacher_class_group DROP FOREIGN KEY fk_teacher_class_group_class_group_id');
        $this->addSql('ALTER TABLE teacher_class_group DROP FOREIGN KEY fk_teacher_class_group_teacher_id');
        $this->addSql('DROP TABLE teacher_class_group');
    }
}
