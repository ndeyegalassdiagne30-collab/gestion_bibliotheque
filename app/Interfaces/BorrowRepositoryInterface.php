<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Borrow;

/**
 * Contrat du repository chargé de gérer les emprunts.
 *
 * Définit les opérations permettant de consulter et de modifier
 * les emprunts sans dépendre directement de l'implémentation
 * de la base de données.
 */
interface BorrowRepositoryInterface
{
    /**
     * Récupère l'ensemble des emprunts.
     *
     * @return Borrow[] Liste complète des emprunts.
     */
    public function all(): array;

    /**
     * Récupère les emprunts actuellement en cours.
     *
     * @return Borrow[] Liste des emprunts non encore retournés.
     */
    public function current(): array;

    /**
     * Recherche un emprunt à partir de son identifiant.
     *
     * @param int $id Identifiant de l'emprunt.
     *
     * @return Borrow|null L'emprunt trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Borrow;

    /**
     * Crée un nouvel emprunt pour un utilisateur et un livre.
     *
     * @param int $userId Identifiant de l'utilisateur.
     * @param int $bookId Identifiant du livre.
     *
     * @return Borrow L'emprunt créé.
     */
    public function create(int $userId, int $bookId): Borrow;

    /**
     * Enregistre le retour d'un emprunt.
     *
     * @param int $id Identifiant de l'emprunt.
     */
    public function markReturned(int $id): void;

    /**
     * Compte le nombre total d'emprunts actuellement en cours.
     *
     * @return int Nombre d'emprunts actifs.
     */
    public function countActive(): int;

    /**
     * Compte le nombre total d'emprunts déjà retournés.
     *
     * @return int Nombre d'emprunts retournés.
     */
    public function countReturned(): int;

    /**
     * Compte les emprunts actuellement en cours pour un utilisateur.
     *
     * @param int $userId Identifiant de l'utilisateur.
     *
     * @return int Nombre d'emprunts actifs de l'utilisateur.
     */
    public function countActiveByUser(int $userId): int;

    /**
     * Vérifie si un utilisateur possède déjà un emprunt en cours
     * pour un livre donné.
     *
     * @param int $userId Identifiant de l'utilisateur.
     * @param int $bookId Identifiant du livre.
     *
     * @return bool True si un emprunt actif existe, sinon false.
     */
    public function hasActiveForUserAndBook(
        int $userId,
        int $bookId
    ): bool;

    /**
     * Récupère tous les emprunts appartenant à un utilisateur.
     *
     * @param int $userId Identifiant de l'utilisateur.
     *
     * @return Borrow[] Liste des emprunts de l'utilisateur.
     */
    public function byUser(int $userId): array;
}