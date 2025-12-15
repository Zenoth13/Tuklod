<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251014143450 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY FK_E00CEDDE28BE1523');
        $this->addSql('DROP INDEX IDX_E00CEDDE28BE1523 ON booking');
        $this->addSql('ALTER TABLE booking ADD showtime DATETIME NOT NULL, DROP showtime_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking ADD showtime_id INT NOT NULL, DROP showtime');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDE28BE1523 FOREIGN KEY (showtime_id) REFERENCES showtime (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_E00CEDDE28BE1523 ON booking (showtime_id)');
    }
}
