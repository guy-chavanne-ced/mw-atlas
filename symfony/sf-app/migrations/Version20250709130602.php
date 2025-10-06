<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

// @formatter:off
/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250709130602 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove brand and campus from ClassGroup';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE class_group DROP FOREIGN KEY FK_8B1765F3AF5D55E1');
        $this->addSql('ALTER TABLE class_group DROP FOREIGN KEY FK_8B1765F344F5D008');
        $this->addSql('DROP INDEX IDX_8B1765F344F5D008 ON class_group');
        $this->addSql('DROP INDEX IDX_8B1765F3AF5D55E1 ON class_group');
        $this->addSql('ALTER TABLE class_group DROP brand_id, DROP campus_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE class_group ADD brand_id INT DEFAULT NULL, ADD campus_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE class_group ADD CONSTRAINT FK_8B1765F3AF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE class_group ADD CONSTRAINT FK_8B1765F344F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_8B1765F344F5D008 ON class_group (brand_id)');
        $this->addSql('CREATE INDEX IDX_8B1765F3AF5D55E1 ON class_group (campus_id)');
    }
}
// @formatter:on