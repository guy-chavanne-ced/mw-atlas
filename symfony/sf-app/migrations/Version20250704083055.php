<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250704083055 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add log_domain table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE log_domain
            (
                id INT AUTO_INCREMENT NOT NULL,
                message TEXT NOT NULL,
                type VARCHAR(255) NOT NULL,
                level SMALLINT NOT NULL,
                extra TEXT,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE log_domain ADD INDEX idx_log_type (type);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE log_domain DROP INDEX idx_log_type;');
        $this->addSql('DROP TABLE log_domain');
    }
}
