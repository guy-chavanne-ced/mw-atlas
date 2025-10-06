<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250807122142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment_period table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE payment_period
            (
                id INT AUTO_INCREMENT NOT NULL,
                start_at TIMESTAMP NOT NULL,
                stop_at TIMESTAMP NOT NULL,
                year_id INT NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP NOT NULL,
                CONSTRAINT uniq_payment_period_year_id_start_at_stop_at UNIQUE (year_id, start_at, stop_at),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE payment_period ADD INDEX idx_payment_period_start_at_stop_at (start_at, stop_at);');
        $this->addSql('ALTER TABLE payment_period ADD CONSTRAINT fk_payment_period_year_id FOREIGN KEY (year_id) REFERENCES year(id);');

    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment_period DROP CONSTRAINT fk_payment_period_year_id;');
        $this->addSql('ALTER TABLE payment_period DROP INDEX idx_payment_period_start_at_stop_at;');
        $this->addSql('DROP TABLE payment_period;');
    }
}
