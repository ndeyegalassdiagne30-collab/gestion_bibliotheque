<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Représente un livre de la bibliothèque.
 *
 * Cette classe encapsule les informations d'un livre ainsi que
 * quelques méthodes permettant de déterminer sa disponibilité.
 */
class Book
{
    /**
     * @param int         $id                Identifiant du livre.
     * @param string      $isbn              ISBN du livre.
     * @param string      $titre             Titre du livre.
     * @param string      $auteur            Auteur du livre.
     * @param string      $description       Description du livre.
     * @param string|null $datePublication    Date de publication.
     * @param int         $quantite           Quantité disponible.
     * @param int|null    $categorieId        Identifiant de la catégorie.
     * @param string|null $categorieLibelle   Libellé de la catégorie.
     * @param string|null $couverture         Chemin ou URL de la couverture.
     * @param int         $totalEmprunts      Nombre total d'emprunts.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $isbn,
        public readonly string $titre,
        public readonly string $auteur,
        public readonly string $description,
        public readonly ?string $datePublication,
        public readonly int $quantite,
        public readonly ?int $categorieId,
        public readonly ?string $categorieLibelle,
        public readonly ?string $couverture = null,
        public readonly int $totalEmprunts = 0,
    ) {}

    /**
     * Construit une instance de Book à partir d'une ligne provenant
     * de la base de données.
     *
     * Les valeurs numériques sont converties explicitement afin
     * de garantir les types attendus par le modèle.
     *
     * @param array<string, mixed> $row Données issues de la base de données.
     *
     * @return self Instance de Book.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            isbn: $row['isbn'],
            titre: $row['titre'],
            auteur: $row['auteur'],
            description: $row['description'],
            datePublication: $row['date_publication'] ?? null,
            quantite: (int) $row['quantite'],
            categorieId: $row['categorie_id'] !== null
                ? (int) $row['categorie_id']
                : null,
            categorieLibelle: $row['categorie_libelle'] ?? null,
            couverture: $row['couverture'] ?? null,
            totalEmprunts: (int) ($row['total_emprunts'] ?? 0),
        );
    }

    /**
     * Détermine si le livre possède au moins un exemplaire disponible.
     *
     * @return bool True si le livre est disponible, sinon false.
     */
    public function disponible(): bool
    {
        return $this->quantite > 0;
    }

    /**
     * Retourne le statut actuel du livre.
     *
     * @return string "Disponible" ou "Indisponible".
     */
    public function statut(): string
    {
        return $this->disponible()
            ? 'Disponible'
            : 'Indisponible';
    }
}