<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// @formatter:off
/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250205170018 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE registration (id INT AUTO_INCREMENT NOT NULL, igor_uid VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', student_id INT NOT NULL, classgroup_id INT NOT NULL, start_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', stop_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', situation VARCHAR(255) NOT NULL, status VARCHAR(255) NOT NULL, exit_reason VARCHAR(255) DEFAULT NULL, exit_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', to_sync TINYINT(1) NOT NULL, INDEX IDX_62A8A7A7CB944F1A (student_id), INDEX IDX_62A8A7A74F695FC6 (classgroup_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A74F695FC6 FOREIGN KEY (classgroup_id) REFERENCES class_group (id)');
        $this->addSql('CREATE INDEX igorUid_idx ON registration (igor_uid)');
        $this->addSql('ALTER TABLE studentpromotion DROP FOREIGN KEY FK_DEA7F6894A9A1217');
        $this->addSql('ALTER TABLE studentpromotion DROP FOREIGN KEY FK_DEA7F689CB944F1A');
        $this->addSql('ALTER TABLE studenttd DROP FOREIGN KEY FK_67D343844A9A1217');
        $this->addSql('ALTER TABLE studenttd DROP FOREIGN KEY FK_67D34384CB944F1A');
        $this->addSql('DROP TABLE studentpromotion');
        $this->addSql('DROP TABLE studenttd');
        $this->addSql('ALTER TABLE log_hp_soap ADD registration_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE log_hp_soap ADD CONSTRAINT FK_BA7B1805833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id)');
        $this->addSql('CREATE INDEX IDX_BA7B1805833D8F43 ON log_hp_soap (registration_id)');
        $this->addSql('ALTER TABLE log_igor_import CHANGE igor_uid igor_uid VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE week ADD hp_number INT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE log_hp_soap DROP FOREIGN KEY FK_BA7B1805833D8F43');
        $this->addSql('CREATE TABLE studentpromotion (student_id INT NOT NULL, class_group_id INT NOT NULL, INDEX IDX_5C56742A4A9A1217 (class_group_id), INDEX IDX_5C56742ACB944F1A (student_id), PRIMARY KEY(student_id, class_group_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE studenttd (student_id INT NOT NULL, class_group_id INT NOT NULL, INDEX IDX_F25767264A9A1217 (class_group_id), INDEX IDX_F2576726CB944F1A (student_id), PRIMARY KEY(student_id, class_group_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE studentpromotion ADD CONSTRAINT FK_DEA7F6894A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE studentpromotion ADD CONSTRAINT FK_DEA7F689CB944F1A FOREIGN KEY (student_id) REFERENCES student (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE studenttd ADD CONSTRAINT FK_67D343844A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE studenttd ADD CONSTRAINT FK_67D34384CB944F1A FOREIGN KEY (student_id) REFERENCES student (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7CB944F1A');
        $this->addSql('DROP INDEX igorUid_idx ON registration');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A74F695FC6');
        $this->addSql('DROP TABLE registration');
        $this->addSql('DROP INDEX IDX_BA7B1805833D8F43 ON log_hp_soap');
        $this->addSql('ALTER TABLE log_hp_soap DROP registration_id');
        $this->addSql('ALTER TABLE log_igor_import CHANGE igor_uid igor_uid VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE week DROP hp_number');
    }
}
// @formatter:on