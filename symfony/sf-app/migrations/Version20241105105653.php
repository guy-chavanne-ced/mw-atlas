<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241105105653 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE generated_week (id INT AUTO_INCREMENT NOT NULL, class_group_id INT NOT NULL, week_id INT DEFAULT NULL, INDEX IDX_D09F2FEF4A9A1217 (class_group_id), INDEX IDX_D09F2FEFC86F3B2F (week_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE week (id INT AUTO_INCREMENT NOT NULL, number INT NOT NULL, year INT NOT NULL, start_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE generated_week ADD CONSTRAINT FK_D09F2FEF4A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id)');
        $this->addSql('ALTER TABLE generated_week ADD CONSTRAINT FK_D09F2FEFC86F3B2F FOREIGN KEY (week_id) REFERENCES week (id)');
        $this->addSql('ALTER TABLE course ADD week_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT FK_169E6FB9C86F3B2F FOREIGN KEY (week_id) REFERENCES week (id)');
        $this->addSql('CREATE INDEX IDX_169E6FB9C86F3B2F ON course (week_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB9C86F3B2F');
        $this->addSql('ALTER TABLE generated_week DROP FOREIGN KEY FK_D09F2FEF4A9A1217');
        $this->addSql('ALTER TABLE generated_week DROP FOREIGN KEY FK_D09F2FEFC86F3B2F');
        $this->addSql('DROP TABLE generated_week');
        $this->addSql('DROP TABLE week');
        $this->addSql('DROP INDEX IDX_169E6FB9C86F3B2F ON course');
        $this->addSql('ALTER TABLE course DROP week_id');
    }
}
