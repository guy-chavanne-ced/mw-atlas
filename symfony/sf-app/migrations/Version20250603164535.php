<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250603164535 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE apprenticeship (id INT AUTO_INCREMENT NOT NULL, company_id INT NOT NULL, tutor_id INT NOT NULL, student_id INT NOT NULL, igor_uid VARCHAR(255) NOT NULL, to_sync TINYINT(1) NOT NULL, in_igor TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_6904B375979B1AD6 (company_id), INDEX IDX_6904B375208F64F1 (tutor_id), INDEX IDX_6904B375CB944F1A (student_id), INDEX igorUid_idx (igor_uid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE apprenticeship_period (id INT AUTO_INCREMENT NOT NULL, apprenticeship_id INT DEFAULT NULL, start_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_AD2B7953FCFE5680 (apprenticeship_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE apprenticeship_period_year (apprenticeship_period_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_A09232845AFA6E8B (apprenticeship_period_id), INDEX IDX_A092328440C1FEA7 (year_id), PRIMARY KEY(apprenticeship_period_id, year_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE company (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(255) NOT NULL, siret VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, to_sync TINYINT(1) NOT NULL, in_igor TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX igorUid_idx (igor_uid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tutor (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, first_name VARCHAR(255) NOT NULL, phone VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, to_sync TINYINT(1) NOT NULL, in_igor TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX igorUid_idx (igor_uid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE apprenticeship ADD CONSTRAINT FK_6904B375979B1AD6 FOREIGN KEY (company_id) REFERENCES company (id)');
        $this->addSql('ALTER TABLE apprenticeship ADD CONSTRAINT FK_6904B375208F64F1 FOREIGN KEY (tutor_id) REFERENCES tutor (id)');
        $this->addSql('ALTER TABLE apprenticeship ADD CONSTRAINT FK_6904B375CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE apprenticeship_period ADD CONSTRAINT FK_AD2B7953FCFE5680 FOREIGN KEY (apprenticeship_id) REFERENCES apprenticeship (id)');
        $this->addSql('ALTER TABLE apprenticeship_period_year ADD CONSTRAINT FK_A09232845AFA6E8B FOREIGN KEY (apprenticeship_period_id) REFERENCES apprenticeship_period (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE apprenticeship_period_year ADD CONSTRAINT FK_A092328440C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hp_object ADD company_id INT DEFAULT NULL, ADD tutor_id INT DEFAULT NULL, ADD apprenticeship_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593979B1AD6 FOREIGN KEY (company_id) REFERENCES company (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593208F64F1 FOREIGN KEY (tutor_id) REFERENCES tutor (id)');
        $this->addSql('ALTER TABLE hp_object ADD CONSTRAINT FK_61103593FCFE5680 FOREIGN KEY (apprenticeship_id) REFERENCES apprenticeship (id)');
        $this->addSql('CREATE INDEX IDX_61103593979B1AD6 ON hp_object (company_id)');
        $this->addSql('CREATE INDEX IDX_61103593208F64F1 ON hp_object (tutor_id)');
        $this->addSql('CREATE INDEX IDX_61103593FCFE5680 ON hp_object (apprenticeship_id)');
        $this->addSql('ALTER TABLE log_hp_soap ADD company_id INT DEFAULT NULL, ADD tutor_id INT DEFAULT NULL, ADD apprenticeship_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE log_hp_soap ADD CONSTRAINT FK_BA7B1805979B1AD6 FOREIGN KEY (company_id) REFERENCES company (id)');
        $this->addSql('ALTER TABLE log_hp_soap ADD CONSTRAINT FK_BA7B1805208F64F1 FOREIGN KEY (tutor_id) REFERENCES tutor (id)');
        $this->addSql('ALTER TABLE log_hp_soap ADD CONSTRAINT FK_BA7B1805FCFE5680 FOREIGN KEY (apprenticeship_id) REFERENCES apprenticeship (id)');
        $this->addSql('CREATE INDEX IDX_BA7B1805979B1AD6 ON log_hp_soap (company_id)');
        $this->addSql('CREATE INDEX IDX_BA7B1805208F64F1 ON log_hp_soap (tutor_id)');
        $this->addSql('CREATE INDEX IDX_BA7B1805FCFE5680 ON log_hp_soap (apprenticeship_id)');
        $this->addSql('ALTER TABLE registration ADD apprenticeship_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7FCFE5680 FOREIGN KEY (apprenticeship_id) REFERENCES apprenticeship (id)');
        $this->addSql('CREATE INDEX IDX_62A8A7A7FCFE5680 ON registration (apprenticeship_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593FCFE5680');
        $this->addSql('ALTER TABLE log_hp_soap DROP FOREIGN KEY FK_BA7B1805FCFE5680');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7FCFE5680');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593979B1AD6');
        $this->addSql('ALTER TABLE log_hp_soap DROP FOREIGN KEY FK_BA7B1805979B1AD6');
        $this->addSql('ALTER TABLE hp_object DROP FOREIGN KEY FK_61103593208F64F1');
        $this->addSql('ALTER TABLE log_hp_soap DROP FOREIGN KEY FK_BA7B1805208F64F1');
        $this->addSql('ALTER TABLE apprenticeship DROP FOREIGN KEY FK_6904B375979B1AD6');
        $this->addSql('ALTER TABLE apprenticeship DROP FOREIGN KEY FK_6904B375208F64F1');
        $this->addSql('ALTER TABLE apprenticeship DROP FOREIGN KEY FK_6904B375CB944F1A');
        $this->addSql('ALTER TABLE apprenticeship_period DROP FOREIGN KEY FK_AD2B7953FCFE5680');
        $this->addSql('ALTER TABLE apprenticeship_period_year DROP FOREIGN KEY FK_A09232845AFA6E8B');
        $this->addSql('ALTER TABLE apprenticeship_period_year DROP FOREIGN KEY FK_A092328440C1FEA7');
        $this->addSql('DROP TABLE apprenticeship');
        $this->addSql('DROP TABLE apprenticeship_period');
        $this->addSql('DROP TABLE apprenticeship_period_year');
        $this->addSql('DROP TABLE company');
        $this->addSql('DROP TABLE tutor');
        $this->addSql('DROP INDEX IDX_61103593979B1AD6 ON hp_object');
        $this->addSql('DROP INDEX IDX_61103593208F64F1 ON hp_object');
        $this->addSql('DROP INDEX IDX_61103593FCFE5680 ON hp_object');
        $this->addSql('ALTER TABLE hp_object DROP company_id, DROP tutor_id, DROP apprenticeship_id');
        $this->addSql('DROP INDEX IDX_BA7B1805979B1AD6 ON log_hp_soap');
        $this->addSql('DROP INDEX IDX_BA7B1805208F64F1 ON log_hp_soap');
        $this->addSql('DROP INDEX IDX_BA7B1805FCFE5680 ON log_hp_soap');
        $this->addSql('ALTER TABLE log_hp_soap DROP company_id, DROP tutor_id, DROP apprenticeship_id');
        $this->addSql('DROP INDEX IDX_62A8A7A7FCFE5680 ON registration');
        $this->addSql('ALTER TABLE registration DROP apprenticeship_id');
    }
}
