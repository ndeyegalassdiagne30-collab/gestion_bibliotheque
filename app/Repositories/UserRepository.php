<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use PDO;

/**
 * Repository chargé de la gestion des utilisateurs en base de données.
 *
 * Fournit les opérations CRUD, la recherche, la gestion des mots de passe
 * ainsi que les statistiques liées aux utilisateurs.
 */
class UserRepository implements UserRepositoryInterface
{
    /**
     * Requête de base permettant de récupérer les utilisateurs
     * avec les informations de leur rôle.
     */
    private const SELECT_WITH_ROLE = <<<'SQL'
        SELECT u.*, r.libelle AS role_libelle
        FROM users u
        JOIN roles r ON r.id = u.role_id
        SQL;

    /**
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Récupère tous les utilisateurs triés par nom et prénom.
     *
     * @return User[]
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_ROLE . ' ORDER BY u.nom, u.prenom'
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Recherche un utilisateur à partir de son identifiant.
     *
     * @param int $id Identifiant de l'utilisateur.
     *
     * @return User|null Utilisateur trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_ROLE . ' WHERE u.id = ?'
        );

        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row === false
            ? null
            : User::fromRow($row);
    }

    /**
     * Recherche un utilisateur à partir de son adresse e-mail.
     *
     * @param string $email Adresse e-mail recherchée.
     *
     * @return User|null Utilisateur trouvé ou null s'il n'existe pas.
     */
    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_ROLE . ' WHERE u.email = ?'
        );

        $stmt->execute([$email]);

        $row = $stmt->fetch();

        return $row === false
            ? null
            : User::fromRow($row);
    }

    /**
     * Recherche des utilisateurs par nom, prénom ou adresse e-mail.
     *
     * La recherche est insensible à la casse.
     *
     * @param string $term Terme de recherche.
     *
     * @return User[]
     */
    public function search(string $term): array
    {
        $like = '%' . $term . '%';

        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_ROLE
            . ' WHERE u.nom ILIKE ?
               OR u.prenom ILIKE ?
               OR u.email ILIKE ?
               ORDER BY u.nom, u.prenom'
        );

        $stmt->execute([
            $like,
            $like,
            $like,
        ]);

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Crée un nouvel utilisateur.
     *
     * L'identifiant généré est récupéré directement grâce à
     * la clause RETURNING de PostgreSQL.
     *
     * @param array<string, mixed> $data Données de l'utilisateur.
     *
     * @return User Utilisateur créé.
     *
     * @throws \RuntimeException Si l'utilisateur créé ne peut pas être retrouvé.
     */
    public function create(array $data): User
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (
                nom,
                prenom,
                email,
                password,
                telephone,
                role_id
            )
            VALUES (?, ?, ?, ?, ?, ?)
            RETURNING id'
        );

        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['password'],
            $data['telephone'] ?? null,
            $data['role_id'],
        ]);

        $id = (int) $stmt->fetchColumn();

        return $this->findById($id)
            ?? throw new \RuntimeException(
                'Utilisateur introuvable après création'
            );
    }

    /**
     * Met à jour les informations générales d'un utilisateur.
     *
     * @param int                  $id   Identifiant de l'utilisateur.
     * @param array<string, mixed> $data Nouvelles données de l'utilisateur.
     */
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users
             SET nom = ?,
                 prenom = ?,
                 email = ?,
                 telephone = ?,
                 role_id = ?
             WHERE id = ?'
        );

        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['telephone'] ?? null,
            $data['role_id'],
            $id,
        ]);
    }

    /**
     * Met à jour le mot de passe d'un utilisateur.
     *
     * Le mot de passe est haché avant d'être enregistré en base.
     *
     * @param int    $id       Identifiant de l'utilisateur.
     * @param string $password Nouveau mot de passe.
     */
    public function updatePassword(int $id, string $password): void
    {
        $this->pdo
            ->prepare(
                'UPDATE users
                 SET password = ?
                 WHERE id = ?'
            )
            ->execute([
                password_hash($password, PASSWORD_DEFAULT),
                $id,
            ]);
    }

    /**
     * Supprime un utilisateur à partir de son identifiant.
     *
     * @param int $id Identifiant de l'utilisateur.
     */
    public function delete(int $id): void
    {
        $this->pdo
            ->prepare('DELETE FROM users WHERE id = ?')
            ->execute([$id]);
    }

    /**
     * Retourne le nombre total d'utilisateurs.
     *
     * @return int Nombre d'utilisateurs.
     */
    public function count(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) FROM users')
            ->fetchColumn();
    }

    /**
     * Récupère les lecteurs ayant le plus d'emprunts actuellement actifs.
     *
     * @param int $limit Nombre maximum de lecteurs à retourner.
     *
     * @return User[]
     */
    public function mostActive(int $limit = 5): array
    {
        $stmt = $this->pdo->query(
            'SELECT u.*,
                    r.libelle AS role_libelle,
                    COUNT(b.id) AS total_emprunts
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             LEFT JOIN borrows b ON b.user_id = u.id
             GROUP BY u.id, r.libelle
             ORDER BY total_emprunts DESC, u.nom, u.prenom
             LIMIT ' . (int) $limit
        );
    
        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Récupère la liste des rôles disponibles.
     *
     * @return array{id: int, libelle: string}[]
     */
    public function roles(): array
    {
        return $this->pdo
            ->query(
                'SELECT id, libelle
                 FROM roles
                 ORDER BY id'
            )
            ->fetchAll();
    }

    /**
     * Transforme les résultats SQL en instances du modèle User.
     *
     * @param array[] $rows Résultats bruts provenant de la base de données.
     *
     * @return User[]
     */
    private function hydrate(array $rows): array
    {
        return array_map(User::fromRow(...), $rows);
    }
}