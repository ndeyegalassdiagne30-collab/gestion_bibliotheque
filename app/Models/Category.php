<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Représente une catégorie de livres de la bibliothèque.
 *
 * Contient les informations permettant d'identifier et de décrire
 * une catégorie.
 */
class Category
{
    /**
     * @param int    $id          Identifiant de la catégorie.
     * @param string $libelle     Nom de la catégorie.
     * @param string $description Description de la catégorie.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $libelle,
        public readonly string $description,
    ) {}

    /**
     * Construit une instance de Category à partir d'une ligne
     * provenant de la base de données.
     *
     * @param array<string, mixed> $row Données issues de la base de données.
     *
     * @return self Instance de Category.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            libelle: $row['libelle'],
            description: $row['description'],
        );
    }
}