<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260330101029 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, utilisateur1_id INTEGER DEFAULT NULL, utilisateur2_id INTEGER DEFAULT NULL, contenu CLOB NOT NULL, date_envoi DATE NOT NULL, CONSTRAINT FK_B6BD307F30F4F973 FOREIGN KEY (utilisateur1_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_B6BD307F2241569D FOREIGN KEY (utilisateur2_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6BD307F30F4F973 ON message (utilisateur1_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6BD307F2241569D ON message (utilisateur2_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE paiement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, reservation_id INTEGER DEFAULT NULL, montant DOUBLE PRECISION NOT NULL, date_paiement DATE NOT NULL, moyen_paiement VARCHAR(255) NOT NULL, CONSTRAINT FK_B1DC7A1EB83297E7 FOREIGN KEY (reservation_id) REFERENCES reservation (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_B1DC7A1EB83297E7 ON paiement (reservation_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE reservation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, tour_id INTEGER DEFAULT NULL, touriste_id INTEGER DEFAULT NULL, date_reservation DATE NOT NULL, statu VARCHAR(255) NOT NULL, CONSTRAINT FK_42C8495515ED8D43 FOREIGN KEY (tour_id) REFERENCES tour (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_42C849555BE3F452 FOREIGN KEY (touriste_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_42C8495515ED8D43 ON reservation (tour_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_42C849555BE3F452 ON reservation (touriste_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, tour_id INTEGER NOT NULL, touriste_id INTEGER NOT NULL, rating INTEGER NOT NULL, comment CLOB DEFAULT NULL, created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
            , CONSTRAINT FK_794381C615ED8D43 FOREIGN KEY (tour_id) REFERENCES tour (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_794381C65BE3F452 FOREIGN KEY (touriste_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_794381C615ED8D43 ON review (tour_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_794381C65BE3F452 ON review (touriste_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE tour (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, guide_id INTEGER DEFAULT NULL, titre VARCHAR(255) NOT NULL, description CLOB NOT NULL, ville VARCHAR(255) NOT NULL, prix DOUBLE PRECISION NOT NULL, date_dispo DATE NOT NULL, note_moyenne DOUBLE PRECISION DEFAULT NULL, images CLOB DEFAULT NULL --(DC2Type:json)
            , CONSTRAINT FK_6AD1F969D7ED1D4B FOREIGN KEY (guide_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_6AD1F969D7ED1D4B ON tour (guide_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL --(DC2Type:json)
            , password VARCHAR(255) NOT NULL, photo_de_profil VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL, discr VARCHAR(255) NOT NULL, note_moyenne DOUBLE PRECISION DEFAULT NULL, biographie CLOB DEFAULT NULL)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_1D1C63B3E7927C74 ON utilisateur (email)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
            , available_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
            , delivered_at DATETIME DEFAULT NULL --(DC2Type:datetime_immutable)
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP TABLE message
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE reservation
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE review
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE tour
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE messenger_messages
        SQL);
    }
}
