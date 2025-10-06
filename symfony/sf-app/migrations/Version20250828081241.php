<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250828081241 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add contract_line_counter field on course';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course ADD contract_line_counter INTEGER;');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course DROP contract_line_counter;');
    }
}
