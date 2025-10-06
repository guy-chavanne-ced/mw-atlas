<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241003115435 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE course_module DROP FOREIGN KEY FK_A21CE765B6E14D6B');
        $this->addSql('DROP TABLE course_topic');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2A2D63F53D');
        $this->addSql('DROP INDEX IDX_B04FDB2A2D63F53D ON action_production');
        $this->addSql('ALTER TABLE action_production DROP course_module_id');
        $this->addSql('DROP INDEX IDX_A21CE765B6E14D6B ON course_module');
        $this->addSql('DROP INDEX igorUid_idx ON course_module');
        $this->addSql('ALTER TABLE course_module DROP course_topic_id, DROP igor_uid, DROP igor_code, DROP hp_rewrite_name, DROP in_igor, DROP to_sync, DROP error');
        $this->addSql('ALTER TABLE log_hp_soap DROP FOREIGN KEY FK_5C79F5C22D63F53D');
        $this->addSql('DROP INDEX IDX_BA7B18052D63F53D ON log_hp_soap');
        $this->addSql('ALTER TABLE log_hp_soap DROP course_module_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE course_topic (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(50) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, igor_code VARCHAR(50) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, hp_rewrite_name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX igorUid_idx (igor_uid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE action_production ADD course_module_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2A2D63F53D FOREIGN KEY (course_module_id) REFERENCES course_module (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B04FDB2A2D63F53D ON action_production (course_module_id)');
        $this->addSql('ALTER TABLE course_module ADD course_topic_id INT DEFAULT NULL, ADD igor_uid VARCHAR(50) DEFAULT NULL, ADD igor_code VARCHAR(50) DEFAULT NULL, ADD hp_rewrite_name VARCHAR(255) DEFAULT NULL, ADD in_igor TINYINT(1) DEFAULT 0 NOT NULL, ADD to_sync TINYINT(1) DEFAULT 0 NOT NULL, ADD error TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE course_module ADD CONSTRAINT FK_A21CE765B6E14D6B FOREIGN KEY (course_topic_id) REFERENCES course_topic (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_A21CE765B6E14D6B ON course_module (course_topic_id)');
        $this->addSql('CREATE INDEX igorUid_idx ON course_module (igor_uid)');
        $this->addSql('ALTER TABLE log_hp_soap ADD course_module_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE log_hp_soap ADD CONSTRAINT FK_5C79F5C22D63F53D FOREIGN KEY (course_module_id) REFERENCES course_module (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_BA7B18052D63F53D ON log_hp_soap (course_module_id)');
    }
}
