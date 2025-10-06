<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240918131710 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course ADD teacher_counter INT DEFAULT NULL, ADD classgroup_counter INT DEFAULT NULL');
        $this->addSql('ALTER TABLE course_module ADD is_forbidden TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE course DROP course_module_label');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course DROP teacher_counter, DROP classgroup_counter');
        $this->addSql('ALTER TABLE course_module DROP is_forbidden');
        $this->addSql('ALTER TABLE course ADD course_module_label VARCHAR(255) DEFAULT NULL');
    }
}
