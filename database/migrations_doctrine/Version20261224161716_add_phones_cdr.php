<?php

declare(strict_types=1);

namespace Database\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261224161716_add_phones_cdr extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE phone_cdr (id INT UNSIGNED AUTO_INCREMENT NOT NULL, source VARCHAR(15) NOT NULL, destination VARCHAR(15) NOT NULL, disposition INT UNSIGNED NOT NULL, start_date_time DATETIME NOT NULL, answered_date_time DATETIME DEFAULT NULL, end_date_time DATETIME NOT NULL, duration_seconds INT UNSIGNED NOT NULL, billable_seconds INT UNSIGNED NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE phone_cdr');
    }
}
