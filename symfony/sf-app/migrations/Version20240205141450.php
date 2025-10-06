<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240205141450 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(
            'ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2A44F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)'
        );
        $this->addSql(
            'ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2AAF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id)'
        );
        $this->addSql(
            'ALTER TABLE action_production ADD CONSTRAINT FK_B04FDB2A2D63F53D FOREIGN KEY (course_module_id) REFERENCES course_module (id)'
        );
        $this->addSql(
            'ALTER TABLE building ADD CONSTRAINT FK_E16F61D4AF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id)'
        );
        $this->addSql(
            'ALTER TABLE class_group ADD CONSTRAINT FK_8B1765F39991E903 FOREIGN KEY (actionProduction_id) REFERENCES action_production (id)'
        );
        $this->addSql(
            'ALTER TABLE class_group ADD CONSTRAINT FK_8B1765F344F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)'
        );
        $this->addSql(
            'ALTER TABLE class_group ADD CONSTRAINT FK_8B1765F3AF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id)'
        );
        $this->addSql(
            'ALTER TABLE classroom ADD CONSTRAINT FK_497D309DE7675C86 FOREIGN KEY (classroom_category_id) REFERENCES classroom_category (id)'
        );
        $this->addSql(
            'ALTER TABLE classroom_category ADD CONSTRAINT FK_337340FA4D2A7E12 FOREIGN KEY (building_id) REFERENCES building (id)'
        );
        $this->addSql(
            'ALTER TABLE contract ADD CONSTRAINT FK_E98F285941807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)'
        );
//        $this->addSql('ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A272576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id) ON DELETE CASCADE');
//        $this->addSql('ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A27D7344663 FOREIGN KEY (action_production_id) REFERENCES action_production (id) ON DELETE CASCADE');
        $this->addSql(
            'ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A272576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE contractap ADD CONSTRAINT FK_9D1C9A27D7344663 FOREIGN KEY (action_production_id) REFERENCES action_production (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9E2576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id)'
        );
        $this->addSql(
            'ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9E44F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)'
        );
        $this->addSql(
            'ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9EAF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id)'
        );
        $this->addSql(
            'ALTER TABLE contract_line ADD CONSTRAINT FK_B961FA9ED7344663 FOREIGN KEY (action_production_id) REFERENCES action_production (id)'
        );
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB92576E0FD FOREIGN KEY (contract_id) REFERENCES contract (id)'
        );
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB941807E1D FOREIGN KEY (teacher_id) REFERENCES teacher (id)'
        );
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB92D63F53D FOREIGN KEY (course_module_id) REFERENCES course_module (id)'
        );
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB9139DF194 FOREIGN KEY (promotion_id) REFERENCES class_group (id)'
        );
        $this->addSql(
            'ALTER TABLE course ADD CONSTRAINT FK_169E6FB9E734CD64 FOREIGN KEY (td_id) REFERENCES class_group (id)'
        );
        $this->addSql(
            'ALTER TABLE course_classroom ADD CONSTRAINT FK_CBDC7031591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE course_classroom ADD CONSTRAINT FK_CBDC70316278D5A8 FOREIGN KEY (classroom_id) REFERENCES classroom (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE course_module ADD CONSTRAINT FK_A21CE765B6E14D6B FOREIGN KEY (course_topic_id) REFERENCES course_topic (id)'
        );
        $this->addSql(
            'ALTER TABLE studentpromotion ADD CONSTRAINT FK_DEA7F689CB944F1A FOREIGN KEY (student_id) REFERENCES student (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE studentpromotion ADD CONSTRAINT FK_DEA7F6894A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE studenttd ADD CONSTRAINT FK_67D34384CB944F1A FOREIGN KEY (student_id) REFERENCES student (id) ON DELETE CASCADE'
        );
        $this->addSql(
            'ALTER TABLE studenttd ADD CONSTRAINT FK_67D343844A9A1217 FOREIGN KEY (class_group_id) REFERENCES class_group (id) ON DELETE CASCADE'
        );
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2A44F5D008');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2AAF5D55E1');
        $this->addSql('ALTER TABLE action_production DROP FOREIGN KEY FK_B04FDB2A2D63F53D');
        $this->addSql('ALTER TABLE building DROP FOREIGN KEY FK_E16F61D4AF5D55E1');
        $this->addSql('ALTER TABLE class_group DROP FOREIGN KEY FK_8B1765F39991E903');
        $this->addSql('ALTER TABLE class_group DROP FOREIGN KEY FK_8B1765F344F5D008');
        $this->addSql('ALTER TABLE class_group DROP FOREIGN KEY FK_8B1765F3AF5D55E1');
        $this->addSql('ALTER TABLE classroom DROP FOREIGN KEY FK_497D309DE7675C86');
        $this->addSql('ALTER TABLE classroom_category DROP FOREIGN KEY FK_337340FA4D2A7E12');
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F285941807E1D');
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9E2576E0FD');
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9E44F5D008');
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9EAF5D55E1');
        $this->addSql('ALTER TABLE contract_line DROP FOREIGN KEY FK_B961FA9ED7344663');
        $this->addSql('ALTER TABLE contractap DROP FOREIGN KEY FK_9D1C9A272576E0FD');
        $this->addSql('ALTER TABLE contractap DROP FOREIGN KEY FK_9D1C9A27D7344663');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB92576E0FD');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB941807E1D');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB92D63F53D');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB9139DF194');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB9E734CD64');
        $this->addSql('ALTER TABLE course_classroom DROP FOREIGN KEY FK_CBDC7031591CC992');
        $this->addSql('ALTER TABLE course_classroom DROP FOREIGN KEY FK_CBDC70316278D5A8');
        $this->addSql('ALTER TABLE course_module DROP FOREIGN KEY FK_A21CE765B6E14D6B');
        $this->addSql('ALTER TABLE studentpromotion DROP FOREIGN KEY FK_DEA7F689CB944F1A');
        $this->addSql('ALTER TABLE studentpromotion DROP FOREIGN KEY FK_DEA7F6894A9A1217');
        $this->addSql('ALTER TABLE studenttd DROP FOREIGN KEY FK_67D34384CB944F1A');
        $this->addSql('ALTER TABLE studenttd DROP FOREIGN KEY FK_67D343844A9A1217');
    }
}
