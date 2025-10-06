<?php

// @formatter:off
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250325161633 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE class_group_year (class_group_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_24D5DAE54A9A1217 (class_group_id), INDEX IDX_24D5DAE540C1FEA7 (year_id), PRIMARY KEY(class_group_id, year_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contract_year (contract_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_D3F73D5F2576E0FD (contract_id), INDEX IDX_D3F73D5F40C1FEA7 (year_id), PRIMARY KEY(contract_id, year_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE coordinator (id INT AUTO_INCREMENT NOT NULL, action_production_id INT NOT NULL, teacher_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_15FE0E6AD7344663 (action_production_id), INDEX IDX_15FE0E6A41807E1D (teacher_id), INDEX IDX_15FE0E6A40C1FEA7 (year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hp_object (id INT AUTO_INCREMENT NOT NULL, year_id INT NOT NULL, student_id INT DEFAULT NULL, teacher_id INT DEFAULT NULL, classroom_id INT DEFAULT NULL, classroom_category_id INT DEFAULT NULL, promotion_id INT DEFAULT NULL, td_id INT DEFAULT NULL, hp_uid VARCHAR(15) DEFAULT NULL, to_sync TINYINT(1) DEFAULT 0 NOT NULL, type VARCHAR(255) NOT NULL, registration_to_sync TINYINT(1) DEFAULT 0, INDEX IDX_6110359340C1FEA7 (year_id), INDEX IDX_61103593CB944F1A (student_id), INDEX IDX_6110359341807E1D (teacher_id), INDEX IDX_611035936278D5A8 (classroom_id), INDEX IDX_61103593E7675C86 (classroom_category_id), INDEX IDX_61103593139DF194 (promotion_id), INDEX IDX_61103593E734CD64 (td_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE registration_year (registration_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_74BC64EB833D8F43 (registration_id), INDEX IDX_74BC64EB40C1FEA7 (year_id), PRIMARY KEY(registration_id, year_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE year (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, start_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_active TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE class_group_year ADD CONSTRAINT FK_24D5DAE54A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE class_group_year ADD CONSTRAINT FK_24D5DAE540C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE contract_year ADD CONSTRAINT FK_D3F73D5F2576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE contract_year ADD CONSTRAINT FK_D3F73D5F40C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE coordinator ADD CONSTRAINT FK_15FE0E6AD7344663 FOREIGN KEY (action_production_id) REFERENCES action_production (id)');
        $this->addSql('ALTER TABLE coordinator ADD CONSTRAINT FK_15FE0E6A41807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)');
        $this->addSql('ALTER TABLE coordinator ADD CONSTRAINT FK_15FE0E6A40C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_6110359340C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_6110359341807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_611035936278D5A8 FOREIGN KEY (classroom_id) REFERENCES classroom (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593E7675C86 FOREIGN KEY (classroom_category_id) REFERENCES classroom_category (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593139DF194 FOREIGN KEY (promotion_id) REFERENCES class_group (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593E734CD64 FOREIGN KEY (td_id) REFERENCES class_group (id)');
        $this->addSql('ALTER TABLE registration_year ADD CONSTRAINT FK_74BC64EB833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE registration_year ADD CONSTRAINT FK_74BC64EB40C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2AE7877946');
        $this->addSql('DROP INDEX IDX_B04FDB2AE7877946 ON action_production');
        $this->addSql('ALTER TABLE action_production DROP coordinator_id');
        $this->addSql('ALTER TABLE class_group DROP hp_uid, DROP in_hp, DROP hp_partition_uid, CHANGE to_sync to_sync TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE classroom DROP hp_uid, DROP in_hp, CHANGE to_sync to_sync TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE classroom_category DROP hp_uid, DROP in_hp, CHANGE to_sync to_sync TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE course_module ADD year_id INT DEFAULT NULL, DROP in_hp');
        $this->addSql('ALTER TABLE course_module ADD CONSTRAINT FK_A21CE76540C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id)');
        $this->addSql('CREATE INDEX IDX_A21CE76540C1FEA7 ON course_module (year_id)');
        $this->addSql('ALTER TABLE log_entity CHANGE logged_at logged_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE student DROP hp_uid, DROP in_hp, CHANGE to_sync to_sync TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE teacher DROP hp_uid, DROP in_hp, CHANGE to_sync to_sync TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE week ADD year_id INT DEFAULT NULL, DROP year');
        $this->addSql('ALTER TABLE week ADD CONSTRAINT FK_5B5A69C040C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id)');
        $this->addSql('CREATE INDEX IDX_5B5A69C040C1FEA7 ON week (year_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course_module DROP FOREIGN KEY FK_A21CE76540C1FEA7');
        $this->addSql('ALTER TABLE week DROP FOREIGN KEY FK_5B5A69C040C1FEA7');
        $this->addSql('ALTER TABLE class_group_year DROP FOREIGN KEY FK_24D5DAE54A9A1217');
        $this->addSql('ALTER TABLE class_group_year DROP FOREIGN KEY FK_24D5DAE540C1FEA7');
        $this->addSql('ALTER TABLE contract_year DROP FOREIGN KEY FK_D3F73D5F2576E0FD');
        $this->addSql('ALTER TABLE contract_year DROP FOREIGN KEY FK_D3F73D5F40C1FEA7');
        $this->addSql('ALTER TABLE coordinator DROP FOREIGN KEY FK_15FE0E6AD7344663');
        $this->addSql('ALTER TABLE coordinator DROP FOREIGN KEY FK_15FE0E6A41807E1D');
        $this->addSql('ALTER TABLE coordinator DROP FOREIGN KEY FK_15FE0E6A40C1FEA7');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_6110359340C1FEA7');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593CB944F1A');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_6110359341807E1D');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_611035936278D5A8');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593E7675C86');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593139DF194');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593E734CD64');
        $this->addSql('ALTER TABLE registration_year DROP FOREIGN KEY FK_74BC64EB833D8F43');
        $this->addSql('ALTER TABLE registration_year DROP FOREIGN KEY FK_74BC64EB40C1FEA7');
        $this->addSql('DROP TABLE class_group_year');
        $this->addSql('DROP TABLE contract_year');
        $this->addSql('DROP TABLE coordinator');
        $this->addSql('DROP TABLE hp_object');
        $this->addSql('DROP TABLE registration_year');
        $this->addSql('DROP TABLE year');
        $this->addSql('ALTER TABLE action_production ADD coordinator_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2AE7877946 FOREIGN KEY (coordinator_id) REFERENCES teacher (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B04FDB2AE7877946 ON action_production (coordinator_id)');
        $this->addSql('ALTER TABLE class_group ADD hp_uid VARCHAR(15) DEFAULT NULL, ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, ADD hp_partition_uid VARCHAR(15) DEFAULT NULL, CHANGE to_sync to_sync TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE classroom ADD hp_uid VARCHAR(15) DEFAULT NULL, ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, CHANGE to_sync to_sync TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE classroom_category ADD hp_uid VARCHAR(15) DEFAULT NULL, ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, CHANGE to_sync to_sync TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('DROP INDEX IDX_A21CE76540C1FEA7 ON course_module');
        $this->addSql('ALTER TABLE course_module ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, DROP year_id');
        $this->addSql('ALTER TABLE log_entity CHANGE logged_at logged_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE student ADD hp_uid VARCHAR(15) DEFAULT NULL, ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, CHANGE to_sync to_sync TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE teacher ADD hp_uid VARCHAR(15) DEFAULT NULL, ADD in_hp TINYINT(1) DEFAULT 0 NOT NULL, CHANGE to_sync to_sync TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('DROP INDEX IDX_5B5A69C040C1FEA7 ON week');
        $this->addSql('ALTER TABLE week ADD year INT NOT NULL, DROP year_id');
    }
}
// @formatter:on