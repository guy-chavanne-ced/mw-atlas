<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240322160915 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE accounting_establishment_brand_campus (id INT AUTO_INCREMENT NOT NULL, accounting_establishment_id INT NOT NULL, brand_id INT NOT NULL, campus_id INT NOT NULL, INDEX IDX_777D0727BEE40621 (accounting_establishment_id), INDEX IDX_777D072744F5D008 (brand_id), INDEX IDX_777D0727AF5D55E1 (campus_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D0727BEE40621 FOREIGN KEY (accounting_establishment_id) REFERENCES accounting_establishment (id)');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D072744F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id)');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus ADD CONSTRAINT FK_777D0727AF5D55E1 FOREIGN KEY (campus_id) REFERENCES campus (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D0727BEE40621');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D072744F5D008');
        $this->addSql('ALTER TABLE accounting_establishment_brand_campus DROP FOREIGN KEY FK_777D0727AF5D55E1');
        $this->addSql('DROP TABLE accounting_establishment_brand_campus');
    }
}
