<?php

declare(strict_types=1);

namespace Database\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261227193429_add_tool_team extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE tools ADD responsible_team_id INT UNSIGNED DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE tools ADD CONSTRAINT FK_EAFADE7733AF12A3 FOREIGN KEY (responsible_team_id) REFERENCES roles (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_EAFADE7733AF12A3 ON tools (responsible_team_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE tools DROP FOREIGN KEY FK_EAFADE7733AF12A3
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_EAFADE7733AF12A3 ON tools
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE tools DROP responsible_team_id
        SQL);
    }
}
