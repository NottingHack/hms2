<?php

declare(strict_types=1);

namespace Database\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261227131750_add_tool_maintenance_logs extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE tool_maintenance (id INT UNSIGNED AUTO_INCREMENT NOT NULL, maintainer_id INT UNSIGNED DEFAULT NULL, tool_id INT UNSIGNED DEFAULT NULL, date DATETIME NOT NULL, comment VARCHAR(255) NOT NULL, INDEX IDX_B5B6E6B785D19953 (maintainer_id), INDEX IDX_B5B6E6B78F7B22CC (tool_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE tool_maintenance ADD CONSTRAINT FK_B5B6E6B785D19953 FOREIGN KEY (maintainer_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE tool_maintenance ADD CONSTRAINT FK_B5B6E6B78F7B22CC FOREIGN KEY (tool_id) REFERENCES tools (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE tool_maintenance DROP FOREIGN KEY FK_B5B6E6B785D19953
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE tool_maintenance DROP FOREIGN KEY FK_B5B6E6B78F7B22CC
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE tool_maintenance
        SQL);
    }
}
