<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250709115243 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add password column on user table + create role_school_user table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ADD password VARCHAR(255) DEFAULT NULL');
        $this->addSql('CREATE TABLE role
            (
                id INT AUTO_INCREMENT NOT NULL,
                code VARCHAR(255) NOT NULL,
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql("INSERT INTO role(id, code) 
            VALUES 
            ('1', 'administrative_department_manager'),
            ('2', 'administrative_director'),
            ('3', 'administrative_manager'),
            ('4', 'project_manager'),
            ('5', 'training_team');
        ");
        $this->addSql('CREATE TABLE role_school_user
            (
                id INT AUTO_INCREMENT NOT NULL,
                role_id INT NOT NULL,
                school_id INT NOT NULL,
                user_id INT NOT NULL,
                CONSTRAINT uniq_role_school_user UNIQUE (role_id, school_id, user_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;'
        );
        $this->addSql('ALTER TABLE role_school_user ADD CONSTRAINT fk_role_school_user_role_id FOREIGN KEY (role_id) REFERENCES role(id);');
        $this->addSql('ALTER TABLE role_school_user ADD CONSTRAINT fk_role_school_user_school_id FOREIGN KEY (school_id) REFERENCES school(id);');
        $this->addSql('ALTER TABLE role_school_user ADD CONSTRAINT fk_role_school_user_user_id FOREIGN KEY (user_id) REFERENCES user(id);');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE role_school_user DROP CONSTRAINT fk_role_school_user_user_id;');
        $this->addSql('ALTER TABLE role_school_user DROP CONSTRAINT fk_role_school_user_school_id;');
        $this->addSql('ALTER TABLE role_school_user DROP CONSTRAINT fk_role_school_user_role_id;');
        $this->addSql('DROP TABLE role_school_user;');
        $this->addSql('DROP TABLE role;');
        $this->addSql('ALTER TABLE user DROP password');
    }
}
