<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241021130245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ap_link (id INT AUTO_INCREMENT NOT NULL, shared_ap_id INT NOT NULL, linked_ap_id INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_16248B196E21F843 (shared_ap_id), INDEX IDX_16248B19204BFAA9 (linked_ap_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE ap_link ADD CONSTRAINT FK_16248B196E21F843 FOREIGN KEY (shared_ap_id) REFERENCES action_production (id)');
        $this->addSql('ALTER TABLE ap_link ADD CONSTRAINT FK_16248B19204BFAA9 FOREIGN KEY (linked_ap_id) REFERENCES action_production (id)');
        $this->addSql('ALTER TABLE action_production DROP is_public');
        $this->addSql('ALTER TABLE action_production ADD is_public TINYINT(1) DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ap_link DROP FOREIGN KEY FK_16248B196E21F843');
        $this->addSql('ALTER TABLE ap_link DROP FOREIGN KEY FK_16248B19204BFAA9');
        $this->addSql('DROP TABLE ap_link');
        $this->addSql('ALTER TABLE action_production DROP is_public');
        $this->addSql('ALTER TABLE action_production ADD is_public INT DEFAULT NULL');
    }
}
