<?php

// @formatter:off
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250709094616 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create ManyToMany table: training_period_year';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE training_period_year (id INT AUTO_INCREMENT NOT NULL, training_period_id INT NOT NULL, year_id INT NOT NULL, INDEX IDX_D9EF834E8207192A (training_period_id), INDEX IDX_D9EF834E40C1FEA7 (year_id), UNIQUE INDEX UNIQ_TRAINING_YEAR (training_period_id, year_id), PRIMARY KEY(id) ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE training_period_year ADD CONSTRAINT FK_D9EF834E8207192A FOREIGN KEY (training_period_id) REFERENCES training_period (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE training_period_year ADD CONSTRAINT FK_D9EF834E40C1FEA7 FOREIGN KEY (year_id) REFERENCES year (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE training_period_year DROP FOREIGN KEY FK_D9EF834E8207192A');
        $this->addSql('ALTER TABLE training_period_year DROP FOREIGN KEY FK_D9EF834E40C1FEA7');
        $this->addSql('DROP TABLE training_period_year');
    }
}
// @formatter:on