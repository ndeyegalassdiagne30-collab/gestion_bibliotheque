<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Category;

/**
 * Contrat du repository chargé de gérer les catégories.
 *
 * Définit les opérations disponibles pour consulter, créer,
 * modifier et supprimer les catégories.
 *
 * L'interface ne dépend pas du système de gestion de base de données.
 * L'implémentation concrète du repository se charge de communiquer
 * avec la source de données utilisée par l'application.
 */
interface CategoryRepositoryInterface
{
    /**
     * Récupère l'ensemble des catégories.
     *
     * @return Category[] Liste des catégories enregistrées.
     */
    public function all(): array;

    /**
     * Recherche une catégorie à partir de son identifiant.
     *
     * @param int $id Identifiant de la catégorie.
     *
     * @return Category|null La catégorie trouvée ou null si elle n'existe pas.
     */
    public function findById(int $id): ?Category;

    /**
     * Crée une nouvelle catégorie.
     *
     * @param array $data Données de la catégorie à enregistrer.
     *
     * @return Category La catégorie créée.
     */
    public function create(array $data): Category;

    /**
     * Met à jour une catégorie existante.
     *
     * @param int   $id   Identifiant de la catégorie.
     * @param array $data Nouvelles données de la catégorie.
     */
    public function update(int $id, array $data): void;

    /**
     * Supprime une catégorie.
     *
     * @param int $id Identifiant de la catégorie à supprimer.
     */
    public function delete(int $id): void;

    /**
     * Compte le nombre total de catégories enregistrées.
     *
     * @return int Nombre de catégories.
     */
    public function count(): int;
}