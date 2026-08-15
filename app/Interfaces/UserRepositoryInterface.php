<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\User;

/**
 * Contrat du repository chargé de gérer les utilisateurs.
 *
 * Définit les opérations nécessaires pour consulter, rechercher,
 * créer, modifier et supprimer les utilisateurs.
 *
 * L'interface ne dépend pas du système de gestion de base de données.
 * L'implémentation du repository est responsable de l'accès aux données.
 */
interface UserRepositoryInterface
{
    /**
     * Récupère l'ensemble des utilisateurs.
     *
     * @return User[] Liste des utilisateurs enregistrés.
     */
    public function all(): array;

    /**
     * Recherche un utilisateur à partir de son identifiant.
     *
     * @param int $id Identifiant de l'utilisateur.
     *
     * @return User|null L'utilisateur trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?User;

    /**
     * Recherche un utilisateur à partir de son adresse e-mail.
     *
     * Cette méthode est notamment utilisée lors de l'authentification.
     *
     * @param string $email Adresse e-mail recherchée.
     *
     * @return User|null L'utilisateur trouvé ou null si aucun utilisateur
     *                  ne correspond à l'adresse fournie.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Recherche des utilisateurs à partir d'un terme.
     *
     * La recherche peut notamment porter sur le nom, le prénom
     * ou l'adresse e-mail.
     *
     * @param string $term Terme recherché.
     *
     * @return User[] Liste des utilisateurs correspondant au terme.
     */
    public function search(string $term): array;

    /**
     * Crée un nouvel utilisateur.
     *
     * @param array $data Données de l'utilisateur à enregistrer.
     *
     * @return User L'utilisateur créé.
     */
    public function create(array $data): User;

    /**
     * Met à jour les informations d'un utilisateur.
     *
     * @param int   $id   Identifiant de l'utilisateur.
     * @param array $data Nouvelles données de l'utilisateur.
     */
    public function update(int $id, array $data): void;

    /**
     * Modifie le mot de passe d'un utilisateur.
     *
     * L'implémentation du repository doit s'assurer que le mot de passe
     * est correctement sécurisé avant son stockage.
     *
     * @param int    $id       Identifiant de l'utilisateur.
     * @param string $password Nouveau mot de passe.
     */
    public function updatePassword(int $id, string $password): void;

    /**
     * Supprime un utilisateur.
     *
     * @param int $id Identifiant de l'utilisateur à supprimer.
     */
    public function delete(int $id): void;

    /**
     * Compte le nombre total d'utilisateurs.
     *
     * @return int Nombre d'utilisateurs enregistrés.
     */
    public function count(): int;

    /**
     * Récupère la liste des rôles disponibles.
     *
     * @return array{id: int, libelle: string}[] Liste des rôles
     *                                            avec leur identifiant
     *                                            et leur libellé.
     */
    public function roles(): array;

    /**
     * Récupère les utilisateurs ayant le plus d'emprunts actifs.
     *
     * @param int $limit Nombre maximum d'utilisateurs à retourner.
     *
     * @return User[] Liste des utilisateurs les plus actifs.
     */
    public function mostActive(int $limit = 5): array;
}