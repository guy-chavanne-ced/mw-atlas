<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250910081138 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add social_security_number field on teacher';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE teacher ADD social_security_number VARCHAR(15) DEFAULT NULL;');

    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE teacher DROP social_security_number;');
    }
}
