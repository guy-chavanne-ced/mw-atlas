<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250703081103 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Alter table course';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course DROP CONSTRAINT FK_169E6FB92576E0FD;');
        $this->addSql('ALTER TABLE course DROP contract_id;');
        $this->addSql('ALTER TABLE course ADD contract_line_id INT;');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT fk_course_contract_line_id FOREIGN KEY (contract_line_id) REFERENCES contract_line(id);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE course DROP CONSTRAINT fk_course_contract_line_id;');
        $this->addSql('ALTER TABLE course DROP contract_line_id;');
        $this->addSql('ALTER TABLE course ADD contract_id INT;');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT FK_169E6FB92576E0FD FOREIGN KEY (contract_id) REFERENCES contract(id);');
    }
}
