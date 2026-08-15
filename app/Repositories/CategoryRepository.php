<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;
use PDO;

/**
 * Repository chargé de la gestion des catégories en base de données.
 *
 * Fournit les opérations de consultation, création, modification
 * et suppression des catégories.
 */
class CategoryRepository implements CategoryRepositoryInterface
{
    /**
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Récupère toutes les catégories triées par ordre alphabétique.
     *
     * @return Category[]
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            'SELECT * FROM categories ORDER BY libelle'
        );

        return array_map(
            Category::fromRow(...),
            $stmt->fetchAll()
        );
    }

    /**
     * Recherche une catégorie à partir de son identifiant.
     *
     * @param int $id Identifiant de la catégorie.
     *
     * @return Category|null La catégorie trouvée ou null si elle n'existe pas.
     */
    public function findById(int $id): ?Category
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM categories WHERE id = ?'
        );

        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row === false
            ? null
            : Category::fromRow($row);
    }

    /**
     * Crée une nouvelle catégorie.
     *
     * Utilise RETURNING id afin de récupérer directement
     * l'identifiant généré par PostgreSQL.
     *
     * @param array<string, mixed> $data Données de la catégorie.
     *
     * @return Category Catégorie créée.
     *
     * @throws \RuntimeException Si la catégorie créée ne peut pas être retrouvée.
     */
    public function create(array $data): Category
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO categories (libelle, description)
             VALUES (?, ?)
             RETURNING id'
        );

        $stmt->execute([
            $data['libelle'],
            $data['description'] ?? '',
        ]);

        $id = (int) $stmt->fetchColumn();

        return $this->findById($id)
            ?? throw new \RuntimeException(
                'Catégorie introuvable après création'
            );
    }

    /**
     * Met à jour les informations d'une catégorie existante.
     *
     * @param int                  $id   Identifiant de la catégorie.
     * @param array<string, mixed> $data Nouvelles données de la catégorie.
     */
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE categories
             SET libelle = ?,
                 description = ?
             WHERE id = ?'
        );

        $stmt->execute([
            $data['libelle'],
            $data['description'] ?? '',
            $id,
        ]);
    }

    /**
     * Supprime une catégorie à partir de son identifiant.
     *
     * @param int $id Identifiant de la catégorie.
     */
    public function delete(int $id): void
    {
        $this->pdo
            ->prepare('DELETE FROM categories WHERE id = ?')
            ->execute([$id]);
    }

    /**
     * Retourne le nombre total de catégories enregistrées.
     *
     * @return int Nombre de catégories.
     */
    public function count(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) FROM categories')
            ->fetchColumn();
    }
}