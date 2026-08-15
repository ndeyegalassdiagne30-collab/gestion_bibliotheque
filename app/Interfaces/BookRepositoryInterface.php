<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Book;

/**
 * Contrat du repository chargé de gérer les livres.
 *
 * Cette interface définit les opérations disponibles pour manipuler
 * les livres sans imposer une technologie particulière de stockage.
 *
 * L'implémentation concrète du repository se charge de communiquer
 * avec la base de données.
 */
interface BookRepositoryInterface
{
    /**
     * Récupère l'ensemble des livres.
     *
     * @return Book[] Liste des livres.
     */
    public function all(): array;

    /**
     * Recherche des livres à partir d'un terme et, éventuellement,
     * d'une catégorie.
     *
     * @param string   $term       Terme recherché.
     * @param int|null $categoryId Identifiant de la catégorie.
     *
     * @return Book[] Liste des livres correspondant aux critères.
     */
    public function search(
        string $term,
        ?int $categoryId = null
    ): array;

    /**
     * Recherche un livre à partir de son identifiant.
     *
     * @param int $id Identifiant du livre.
     *
     * @return Book|null Le livre trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Book;

    /**
     * Récupère les livres actuellement disponibles.
     *
     * @return Book[] Liste des livres dont le stock est supérieur à zéro.
     */
    public function findAvailable(): array;

    /**
     * Récupère les livres actuellement indisponibles.
     *
     * @return Book[] Liste des livres dont le stock est nul ou inférieur.
     */
    public function findUnavailable(): array;

    /**
     * Crée un nouveau livre.
     *
     * @param array $data Données du livre à enregistrer.
     *
     * @return Book Le livre créé.
     */
    public function create(array $data): Book;

    /**
     * Met à jour les informations d'un livre existant.
     *
     * @param int   $id   Identifiant du livre.
     * @param array $data Nouvelles données du livre.
     */
    public function update(int $id, array $data): void;

    /**
     * Supprime un livre.
     *
     * @param int $id Identifiant du livre à supprimer.
     */
    public function delete(int $id): void;

    /**
     * Compte le nombre total de livres enregistrés.
     *
     * @return int Nombre total de livres.
     */
    public function count(): int;

    /**
     * Compte le nombre de livres actuellement disponibles.
     *
     * @return int Nombre de livres disponibles.
     */
    public function countAvailable(): int;

    /**
     * Récupère les livres les plus empruntés.
     *
     * @param int $limit Nombre maximum de livres à retourner.
     *
     * @return Book[] Liste des livres classés par nombre d'emprunts.
     */
    public function mostBorrowed(int $limit = 5): array;

    /**
     * Diminue la quantité disponible d'un livre d'une unité.
     *
     * Cette opération est utilisée lorsqu'un livre est emprunté.
     *
     * @param int $id Identifiant du livre.
     */
    public function decrementStock(int $id): void;

    /**
     * Augmente la quantité disponible d'un livre d'une unité.
     *
     * Cette opération est utilisée lorsqu'un livre est retourné.
     *
     * @param int $id Identifiant du livre.
     */
    public function incrementStock(int $id): void;
}