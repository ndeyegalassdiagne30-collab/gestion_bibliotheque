-- =============================================================
-- Bibliothèque du Savoir - Schéma de la base de données
-- PostgreSQL
-- =============================================================

-- La base de données doit être créée séparément avec :
-- CREATE DATABASE bibliotheque;

-- Une fois connecté à la base "bibliotheque", exécuter ce script.


-- -------------------------------------------------------------
-- Réinitialisation
-- -------------------------------------------------------------
-- Les tables sont supprimées dans l'ordre inverse des dépendances
-- afin de pouvoir recréer complètement le schéma.

DROP TABLE IF EXISTS remember_tokens CASCADE;
DROP TABLE IF EXISTS borrows CASCADE;
DROP TABLE IF EXISTS books CASCADE;
DROP TABLE IF EXISTS categories CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS roles CASCADE;


-- -------------------------------------------------------------
-- Rôles
-- -------------------------------------------------------------

CREATE TABLE roles (
    id      INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL UNIQUE
);


-- -------------------------------------------------------------
-- Utilisateurs
-- -------------------------------------------------------------

CREATE TABLE users (
    id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom           VARCHAR(100) NOT NULL,
    prenom        VARCHAR(100) NOT NULL,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    telephone     VARCHAR(30),
    role_id       INTEGER NOT NULL,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id)
        REFERENCES roles (id)
);


-- -------------------------------------------------------------
-- Catégories
-- -------------------------------------------------------------

CREATE TABLE categories (
    id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libelle     VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);


-- -------------------------------------------------------------
-- Livres
-- -------------------------------------------------------------

CREATE TABLE books (
    id               INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    isbn             VARCHAR(20) NOT NULL UNIQUE,
    titre            VARCHAR(255) NOT NULL,
    auteur           VARCHAR(255) NOT NULL,
    description      TEXT,
    date_publication DATE,
    quantite         INTEGER NOT NULL DEFAULT 1,
    couverture       VARCHAR(255),
    categorie_id     INTEGER,

    CONSTRAINT fk_books_categorie
        FOREIGN KEY (categorie_id)
        REFERENCES categories (id)
        ON DELETE SET NULL
);


-- -------------------------------------------------------------
-- Emprunts
-- -------------------------------------------------------------

CREATE TABLE borrows (
    id                 INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id            INTEGER NOT NULL,
    book_id            INTEGER NOT NULL,
    date_emprunt       DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour        DATE,

    statut VARCHAR(20) NOT NULL DEFAULT 'en_cours',

    CONSTRAINT fk_borrows_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_borrows_book
        FOREIGN KEY (book_id)
        REFERENCES books (id)
        ON DELETE CASCADE,

    CONSTRAINT chk_borrows_statut
        CHECK (statut IN ('en_cours', 'retourne'))
);


-- -------------------------------------------------------------
-- Tokens de connexion persistante
-- « Se souvenir de moi »
-- -------------------------------------------------------------

CREATE TABLE remember_tokens (
    id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id    INTEGER NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL,

    CONSTRAINT fk_remember_tokens_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE
);