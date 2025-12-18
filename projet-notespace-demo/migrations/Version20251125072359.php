<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125072359 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE page (id SERIAL NOT NULL, workspace_id INT NOT NULL, titre VARCHAR(255) NOT NULL, contenu TEXT NOT NULL, date_creation TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, date_modification TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_140AB62082D40A1F ON page (workspace_id)');
        $this->addSql('COMMENT ON COLUMN page.date_creation IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE page_tag (page_id INT NOT NULL, tag_id INT NOT NULL, PRIMARY KEY(page_id, tag_id))');
        $this->addSql('CREATE INDEX IDX_CF36BF12C4663E4 ON page_tag (page_id)');
        $this->addSql('CREATE INDEX IDX_CF36BF12BAD26311 ON page_tag (tag_id)');
        $this->addSql('CREATE TABLE tag (id SERIAL NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE workspace (id SERIAL NOT NULL, owner_id INT NOT NULL, nom VARCHAR(255) NOT NULL, description TEXT NOT NULL, date_creation TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8D9400197E3C61F9 ON workspace (owner_id)');
        $this->addSql('COMMENT ON COLUMN workspace.date_creation IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE page ADD CONSTRAINT FK_140AB62082D40A1F FOREIGN KEY (workspace_id) REFERENCES workspace (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE page_tag ADD CONSTRAINT FK_CF36BF12C4663E4 FOREIGN KEY (page_id) REFERENCES page (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE page_tag ADD CONSTRAINT FK_CF36BF12BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE workspace ADD CONSTRAINT FK_8D9400197E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE page DROP CONSTRAINT FK_140AB62082D40A1F');
        $this->addSql('ALTER TABLE page_tag DROP CONSTRAINT FK_CF36BF12C4663E4');
        $this->addSql('ALTER TABLE page_tag DROP CONSTRAINT FK_CF36BF12BAD26311');
        $this->addSql('ALTER TABLE workspace DROP CONSTRAINT FK_8D9400197E3C61F9');
        $this->addSql('DROP TABLE page');
        $this->addSql('DROP TABLE page_tag');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE workspace');
    }
}
