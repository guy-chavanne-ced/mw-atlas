<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208074802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(
            'CREATE TABLE log_igor_import (id INT AUTO_INCREMENT NOT NULL, classname VARCHAR(255) NOT NULL, igor_uid VARCHAR(255) NOT NULL, message VARCHAR(255) NOT NULL, attrib_name VARCHAR(255) NOT NULL, value VARCHAR(255) NOT NULL, first_view DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', last_view DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', count_view INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB'
        );
        $this->addSql('DROP TABLE igor_sync_log');
        $this->addSql('RENAME TABLE hp_soap_log TO log_hp_soap');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE log_igor_import');
        $this->addSql(
            'CREATE TABLE igor_sync_log (id INT AUTO_INCREMENT NOT NULL, message VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, type VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' '
        );
        $this->addSql('RENAME TABLE log_hp_soap TO hp_soap_log');
    }
}
