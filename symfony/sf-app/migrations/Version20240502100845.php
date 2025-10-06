<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240502100845 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX igorUid_idx ON brand (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON campus (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON accounting_establishment (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON action_production (igor_uid)');
        $this->addSql('CREATE INDEX code_idx ON action_production (action_production_code)');
        $this->addSql('CREATE INDEX igorUid_idx ON building (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON class_group (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON classroom (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON classroom_category (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON contract (igor_uid, amendment_contract_number)');
        $this->addSql('CREATE INDEX igorUid_idx ON course (igor_uid)');
        $this->addSql('CREATE INDEX hpUid_idx ON course (hp_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON course_module (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON course_topic (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON region (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON student (igor_uid)');
        $this->addSql('CREATE INDEX igorUid_idx ON teacher (igor_uid)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX igorUid_idx ON brand');
        $this->addSql('DROP INDEX igorUid_idx ON campus');
        $this->addSql('DROP INDEX igorUid_idx ON accounting_establishment');
        $this->addSql('DROP INDEX igorUid_idx ON action_production');
        $this->addSql('DROP INDEX code_idx ON action_production');
        $this->addSql('DROP INDEX igorUid_idx ON building');
        $this->addSql('DROP INDEX igorUid_idx ON class_group');
        $this->addSql('DROP INDEX igorUid_idx ON classroom');
        $this->addSql('DROP INDEX igorUid_idx ON classroom_category');
        $this->addSql('DROP INDEX igorUid_idx ON contract');
        $this->addSql('DROP INDEX igorUid_idx ON course');
        $this->addSql('DROP INDEX hpUid_idx ON course');
        $this->addSql('DROP INDEX igorUid_idx ON course_module');
        $this->addSql('DROP INDEX igorUid_idx ON course_topic');
        $this->addSql('DROP INDEX igorUid_idx ON region');
        $this->addSql('DROP INDEX igorUid_idx ON student');
        $this->addSql('DROP INDEX igorUid_idx ON teacher');
    }
}
