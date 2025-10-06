<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// @formatter:off
/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250418121617 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE school (id INT AUTO_INCREMENT NOT NULL, brand_id INT NOT NULL, region_id INT NOT NULL, igor_uid VARCHAR(255) NOT NULL, type VARCHAR(255) DEFAULT NULL, to_hp_sync TINYINT(1) DEFAULT NULL, to_learning360_sync TINYINT(1) DEFAULT NULL, INDEX IDX_F99EDABB44F5D008 (brand_id), INDEX IDX_F99EDABB98260155 (region_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE school_establishment (id INT AUTO_INCREMENT NOT NULL, school_id INT DEFAULT NULL, establishment_id INT DEFAULT NULL, INDEX IDX_F7FD1DD0C32A47EE (school_id), INDEX IDX_F7FD1DD08565851 (establishment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE school ADD CONSTRAINT FK_F99EDABB44F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)');
        $this->addSql('ALTER TABLE school ADD CONSTRAINT FK_F99EDABB98260155 FOREIGN KEY (region_id) REFERENCES region (id)');
        $this->addSql('ALTER TABLE school_establishment ADD CONSTRAINT FK_F7FD1DD0C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)');
        $this->addSql('ALTER TABLE school_establishment ADD CONSTRAINT FK_F7FD1DD08565851 FOREIGN KEY (establishment_id) REFERENCES accounting_establishment (id)');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D072744F5D008');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D0727AF5D55E1');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D0727BEE40621');
        $this->addSql('DROP TABLE accounting_establishment_brand_campus');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2A44F5D008');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2AAF5D55E1');
        $this->addSql('DROP INDEX IDX_B04FDB2A44F5D008 ON action_production');
        $this->addSql('DROP INDEX IDX_B04FDB2AAF5D55E1 ON action_production');
        $this->addSql('ALTER TABLE training_period ADD brand_id INT NOT NULL, ADD region_id INT NOT NULL');
        $this->addSql('ALTER TABLE training_period ADD CONSTRAINT FK_F654D9A144F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)');
        $this->addSql('ALTER TABLE training_period ADD CONSTRAINT FK_F654D9A198260155 FOREIGN KEY (region_id) REFERENCES region (id)');
        $this->addSql('CREATE INDEX IDX_F654D9A144F5D008 ON training_period (brand_id)');
        $this->addSql('CREATE INDEX IDX_F654D9A198260155 ON training_period (region_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE accounting_establishment_brand_campus (id INT AUTO_INCREMENT NOT NULL, accounting_establishment_id INT NOT NULL, brand_id INT NOT NULL, campus_id INT NOT NULL, INDEX IDX_777D072744F5D008 (brand_id), INDEX IDX_777D0727AF5D55E1 (campus_id), INDEX IDX_777D0727BEE40621 (accounting_establishment_id), UNIQUE INDEX UNIQ_777D0727BEE4062144F5D008AF5D55E1 (accounting_establishment_id, brand_id, campus_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D072744F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D0727AF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D0727BEE40621 FOREIGN KEY (accounting_establishment_id) REFERENCES accounting_establishment (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE school DROP FOREIGN KEY FK_F99EDABB44F5D008');
        $this->addSql('ALTER TABLE school DROP FOREIGN KEY FK_F99EDABB98260155');
        $this->addSql('ALTER TABLE school_establishment DROP FOREIGN KEY FK_F7FD1DD0C32A47EE');
        $this->addSql('ALTER TABLE school_establishment DROP FOREIGN KEY FK_F7FD1DD08565851');
        $this->addSql('DROP TABLE school');
        $this->addSql('DROP TABLE school_establishment');
        $this->addSql('ALTER TABLE action_production ADD brand_id INT DEFAULT NULL, ADD campus_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2A44F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2AAF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B04FDB2A44F5D008 ON action_production (brand_id)');
        $this->addSql('CREATE INDEX IDX_B04FDB2AAF5D55E1 ON action_production (campus_id)');
        $this->addSql('ALTER TABLE training_period DROP FOREIGN KEY FK_F654D9A144F5D008');
        $this->addSql('ALTER TABLE training_period DROP FOREIGN KEY FK_F654D9A198260155');
        $this->addSql('DROP INDEX IDX_F654D9A144F5D008 ON training_period');
        $this->addSql('DROP INDEX IDX_F654D9A198260155 ON training_period');
        $this->addSql('ALTER TABLE training_period DROP brand_id, DROP region_id');
    }
}
// @formatter:on