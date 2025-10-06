<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250410120415 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Learning360 Object';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            'CREATE TABLE learning360_object (
                     id INT AUTO_INCREMENT NOT NULL,
                     learning360_uid VARCHAR(255) DEFAULT NULL, 
                     to_sync TINYINT(1) DEFAULT NULL, 
                     to_sync_right TINYINT(1) DEFAULT NULL, 
                     type VARCHAR(255) NOT NULL, 
                     student_id INT DEFAULT NULL, 
                     teacher_id INT DEFAULT NULL,
                     brand_id INT DEFAULT NULL,
                     region_id INT DEFAULT NULL,
                     school_id INT DEFAULT NULL,
                     training_period_id INT DEFAULT NULL, 
                     promotion_id INT DEFAULT NULL,
                     td_id INT DEFAULT NULL,
                     created_at DATETIME NOT NULL,
                     updated_at DATETIME DEFAULT NULL,
                     INDEX IDX_C3EDC403CB944F1A (student_id), 
                     INDEX IDX_C3EDC40341807E1D (teacher_id), 
                     INDEX IDX_C3EDC40344F5D008 (brand_id), 
                     INDEX IDX_C3EDC40398260155 (region_id),
                     INDEX IDX_C3EDC403C32A47EE (school_id),
                     INDEX IDX_C3EDC4038207192A (training_period_id),
                     INDEX IDX_C3EDC403139DF194 (promotion_id),
                     INDEX IDX_C3EDC403E734CD64 (td_id),
                     PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC403CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC40341807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC40344F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC40398260155 FOREIGN KEY (region_id) REFERENCES region (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC403C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC4038207192A FOREIGN KEY (training_period_id) REFERENCES training_period (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC403139DF194 FOREIGN KEY (promotion_id) REFERENCES class_group (id)'
        );

        $this->addSql(
            'ALTER TABLE learning360_object ADD CONSTRAINT FK_C3EDC403E734CD64 FOREIGN KEY (td_id) REFERENCES class_group (id)'
        );

        $this->addSql('ALTER TABLE log_entity CHANGE logged_at logged_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE learning360_object DROP FOREIGN KEY FK_C3EDC403CB944F1A');
        $this->addSql('ALTER TABLE learning360_object DROP FOREIGN KEY FK_C3EDC40341807E1D');
        $this->addSql('DROP TABLE learning360_object');
        $this->addSql('ALTER TABLE log_entity CHANGE logged_at logged_at DATETIME NOT NULL');
    }
}
