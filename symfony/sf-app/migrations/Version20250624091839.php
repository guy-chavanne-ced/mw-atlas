<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250624091839 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create course_type table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE course_type
            (
                id INT AUTO_INCREMENT NOT NULL,
                ypareo_uid INT NOT NULL,
                name VARCHAR(50) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE course_type ADD INDEX idx_course_type_ypareo_uid (ypareo_uid);');
        $this->addSql('ALTER TABLE course_type ADD UNIQUE uniq_course_type_name (name);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course_type DROP INDEX uniq_course_type_name;');
        $this->addSql('ALTER TABLE course_type DROP INDEX idx_course_type_ypareo_uid;');
        $this->addSql('DROP TABLE course_type;');
    }
}
