<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250820124749 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment_synchronization table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE payment_data_import
            (
                id INT AUTO_INCREMENT NOT NULL,
                synchronization_date TIMESTAMP NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE payment_data_import ADD INDEX idx_payment_data_import_synchronization_date (synchronization_date);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment_data_import DROP INDEX idx_payment_data_import_synchronization_date;');
        $this->addSql('DROP TABLE payment_data_import;');
    }
}
