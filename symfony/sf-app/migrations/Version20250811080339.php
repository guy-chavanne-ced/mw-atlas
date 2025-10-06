<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250811080339 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment_export_status, payment_export, payment_item_status, payment_item_course, payment_item_complementary_activity';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE payment_export_status
            (
                id INT AUTO_INCREMENT NOT NULL,
                code VARCHAR(255) NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql("
            INSERT INTO payment_export_status (id, code) 
            VALUES
            (1, 'payment.export.status.in_qualifying_process'),
            (2, 'payment.export.status.waiting_for_processing_by_payroll');
        ");
        $this->addSql('CREATE TABLE payment_export
            (
                id INT AUTO_INCREMENT NOT NULL,
                accounting_establishment_id INT NOT NULL,
                payment_period_id INT NOT NULL,
                payment_export_status_id INT NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP NOT NULL,
                CONSTRAINT uniq_pe_accounting_establishment_id_payment_period_id UNIQUE (accounting_establishment_id, payment_period_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE payment_export ADD CONSTRAINT fk_pe_accounting_establishment_id FOREIGN KEY (accounting_establishment_id) REFERENCES accounting_establishment(id);');
        $this->addSql('ALTER TABLE payment_export ADD CONSTRAINT fk_pe_payment_period_id FOREIGN KEY (payment_period_id) REFERENCES payment_period(id);');
        $this->addSql('CREATE TABLE payment_item_status
            (
                id INT AUTO_INCREMENT NOT NULL,
                code VARCHAR(255) NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql("
            INSERT INTO payment_item_status (id, code) 
            VALUES
            (1, 'payment.item.status.transmit_to_payroll'),
            (2, 'payment.item.status.do_not_transmit_to_payroll');
        ");
        $this->addSql('CREATE TABLE payment_item_course
            (
                id INT AUTO_INCREMENT NOT NULL,
                payment_export_id INT NOT NULL,
                course_id INT NOT NULL,
                payment_item_status_id INT,
                CONSTRAINT uniq_pic_payment_export_id_course_id UNIQUE (payment_export_id, course_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE payment_item_course ADD CONSTRAINT fk_pic_payment_export_id FOREIGN KEY (payment_export_id) REFERENCES payment_export(id);');
        $this->addSql('ALTER TABLE payment_item_course ADD CONSTRAINT fk_pic_course_id FOREIGN KEY (course_id) REFERENCES course(id);');
        $this->addSql('CREATE TABLE payment_item_complementary_activity
            (
                id INT AUTO_INCREMENT NOT NULL,
                payment_export_id INT NOT NULL,
                complementary_activity_id INT NOT NULL,
                payment_item_status_id INT,
                CONSTRAINT uniq_pica_payment_export_id_course_id UNIQUE (payment_export_id, complementary_activity_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE payment_item_complementary_activity ADD CONSTRAINT fk_pica_payment_export_id FOREIGN KEY (payment_export_id) REFERENCES payment_export(id);');
        $this->addSql('ALTER TABLE payment_item_complementary_activity ADD CONSTRAINT fk_pica_complementary_activity_id FOREIGN KEY (complementary_activity_id) REFERENCES complementary_activity(id);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment_item_complementary_activity DROP CONSTRAINT fk_pica_complementary_activity_id;');
        $this->addSql('ALTER TABLE payment_item_complementary_activity DROP CONSTRAINT fk_pica_payment_export_id;');
        $this->addSql('DROP TABLE payment_item_complementary_activity;');
        $this->addSql('ALTER TABLE payment_item_course DROP CONSTRAINT fk_pic_course_id;');
        $this->addSql('ALTER TABLE payment_item_course DROP CONSTRAINT fk_pic_payment_export_id;');
        $this->addSql('DROP TABLE payment_item_course;');
        $this->addSql('DROP TABLE payment_item_status;');
        $this->addSql('ALTER TABLE payment_export DROP CONSTRAINT fk_pe_payment_period_id;');
        $this->addSql('ALTER TABLE payment_export DROP CONSTRAINT fk_pe_accounting_establishment_id;');
        $this->addSql('DROP TABLE payment_export;');
        $this->addSql('DROP TABLE payment_export_status;');
    }
}
