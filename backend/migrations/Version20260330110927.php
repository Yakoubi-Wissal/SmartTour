<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260330110927 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__reservation AS SELECT id, tour_id, touriste_id, date_reservation, statu FROM reservation
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE reservation
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE reservation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, tour_id INTEGER DEFAULT NULL, touriste_id INTEGER DEFAULT NULL, date_reservation DATE NOT NULL, statu VARCHAR(255) NOT NULL, CONSTRAINT FK_42C8495515ED8D43 FOREIGN KEY (tour_id) REFERENCES tour (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_42C849555BE3F452 FOREIGN KEY (touriste_id) REFERENCES utilisateur (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO reservation (id, tour_id, touriste_id, date_reservation, statu) SELECT id, tour_id, touriste_id, date_reservation, statu FROM __temp__reservation
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE __temp__reservation
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX idx_reservation_tour ON reservation (tour_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX idx_reservation_touriste ON reservation (touriste_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__utilisateur AS SELECT id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie FROM utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL --(DC2Type:json)
            , password VARCHAR(255) NOT NULL, photo_de_profil VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL, discr VARCHAR(255) NOT NULL, note_moyenne DOUBLE PRECISION DEFAULT NULL, biographie CLOB DEFAULT NULL)
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO utilisateur (id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie) SELECT id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie FROM __temp__utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE __temp__utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_1D1C63B3E7927C74 ON utilisateur (email)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX idx_utilisateur_email ON utilisateur (email)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__reservation AS SELECT id, tour_id, touriste_id, date_reservation, statu FROM reservation
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE reservation
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE reservation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, tour_id INTEGER DEFAULT NULL, touriste_id INTEGER DEFAULT NULL, date_reservation DATE NOT NULL, statu VARCHAR(255) NOT NULL, CONSTRAINT FK_42C8495515ED8D43 FOREIGN KEY (tour_id) REFERENCES tour (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_42C849555BE3F452 FOREIGN KEY (touriste_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO reservation (id, tour_id, touriste_id, date_reservation, statu) SELECT id, tour_id, touriste_id, date_reservation, statu FROM __temp__reservation
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE __temp__reservation
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_42C849555BE3F452 ON reservation (touriste_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_42C8495515ED8D43 ON reservation (tour_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__utilisateur AS SELECT id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie FROM utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL --(DC2Type:json)
            , password VARCHAR(255) NOT NULL, photo_de_profil VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL, discr VARCHAR(255) NOT NULL, note_moyenne DOUBLE PRECISION DEFAULT NULL, biographie CLOB DEFAULT NULL)
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO utilisateur (id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie) SELECT id, nom, prenom, email, roles, password, photo_de_profil, updated_at, discr, note_moyenne, biographie FROM __temp__utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE __temp__utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_1D1C63B3E7927C74 ON utilisateur (email)
        SQL);
    }
}
