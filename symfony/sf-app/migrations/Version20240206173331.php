<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240206173331 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hp_soap_log ADD student_id INT DEFAULT NULL, ADD teacher_id INT DEFAULT NULL, ADD td_id INT DEFAULT NULL, ADD promotion_id INT DEFAULT NULL, ADD classroom_id INT DEFAULT NULL, ADD classroom_category_id INT DEFAULT NULL, ADD course_id INT DEFAULT NULL, ADD course_module_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C2CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C241807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C2E734CD64 FOREIGN KEY (td_id) REFERENCES class_group (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C2139DF194 FOREIGN KEY (promotion_id) REFERENCES class_group (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C26278D5A8 FOREIGN KEY (classroom_id) REFERENCES classroom (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C2E7675C86 FOREIGN KEY (classroom_category_id) REFERENCES classroom_category (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C2591CC992 FOREIGN KEY (course_id) REFERENCES course (id)');
        $this->addSql('ALTER TABLE hp_soap_log ADD CONSTRAINT FK_5C79F5C22D63F53D FOREIGN KEY (course_module_id) REFERENCES course_module (id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C2CB944F1A ON hp_soap_log (student_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C241807E1D ON hp_soap_log (teacher_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C2E734CD64 ON hp_soap_log (td_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C2139DF194 ON hp_soap_log (promotion_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C26278D5A8 ON hp_soap_log (classroom_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C2E7675C86 ON hp_soap_log (classroom_category_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C2591CC992 ON hp_soap_log (course_id)');
        $this->addSql('CREATE INDEX IDX_5C79F5C22D63F53D ON hp_soap_log (course_module_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C2CB944F1A');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C241807E1D');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C2E734CD64');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C2139DF194');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C26278D5A8');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C2E7675C86');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C2591CC992');
        $this->addSql('ALTER TABLE hp_soap_log DROP FOREIGN KEY FK_5C79F5C22D63F53D');
        $this->addSql('DROP INDEX IDX_5C79F5C2CB944F1A ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C241807E1D ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C2E734CD64 ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C2139DF194 ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C26278D5A8 ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C2E7675C86 ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C2591CC992 ON hp_soap_log');
        $this->addSql('DROP INDEX IDX_5C79F5C22D63F53D ON hp_soap_log');
        $this->addSql('ALTER TABLE hp_soap_log DROP student_id, DROP teacher_id, DROP td_id, DROP promotion_id, DROP classroom_id, DROP classroom_category_id, DROP course_id, DROP course_module_id');
    }
}
