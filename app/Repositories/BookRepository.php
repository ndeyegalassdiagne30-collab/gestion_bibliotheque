<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\BookRepositoryInterface;
use App\Models\Book;
use PDO;

/**
 * Repository chargé de la persistance et de la récupération des livres.
 *
 * Fournit les opérations CRUD, la recherche, la gestion du stock
 * ainsi que les statistiques liées aux emprunts.
 */
class BookRepository implements BookRepositoryInterface
{
    /**
     * Requête de base permettant de récupérer les livres avec leur catégorie.
     *
     * Le LEFT JOIN permet de conserver les livres qui ne possèdent
     * aucune catégorie associée.
     */
    private const SELECT_WITH_CATEGORY = <<<'SQL'
        SELECT b.*, c.libelle AS categorie_libelle
        FROM books b
        LEFT JOIN categories c ON c.id = b.categorie_id
        SQL;

    /**
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Récupère l'ensemble des livres triés par titre.
     *
     * @return Book[]
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_CATEGORY . ' ORDER BY b.titre'
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Recherche des livres par titre, auteur ou ISBN.
     *
     * La recherche est insensible à la casse.
     *
     * @param string   $term       Terme recherché.
     * @param int|null $categoryId Identifiant de la catégorie.
     *
     * @return Book[]
     */
    public function search(string $term, ?int $categoryId = null): array
    {
        $sql = self::SELECT_WITH_CATEGORY
            . ' WHERE (
                b.titre ILIKE ?
                OR b.auteur ILIKE ?
                OR b.isbn ILIKE ?
            )';
    
        $params = [
            '%' . $term . '%',
            '%' . $term . '%',
            '%' . $term . '%',
        ];
    
        if ($categoryId !== null) {
            $sql .= ' AND b.categorie_id = ?';
            $params[] = $categoryId;
        }
    
        $sql .= ' ORDER BY b.titre';
    
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    
        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Recherche un livre à partir de son identifiant.
     *
     * @param int $id Identifiant du livre.
     *
     * @return Book|null Le livre trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Book
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_CATEGORY . ' WHERE b.id = ?'
        );

        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row === false
            ? null
            : Book::fromRow($row);
    }

    /**
     * Récupère les livres disponibles à l'emprunt.
     *
     * @return Book[]
     */
    public function findAvailable(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_CATEGORY
            . ' WHERE b.quantite > 0 ORDER BY b.titre'
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Récupère les livres actuellement indisponibles.
     *
     * @return Book[]
     */
    public function findUnavailable(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_CATEGORY
            . ' WHERE b.quantite <= 0 ORDER BY b.titre'
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Crée un nouveau livre et retourne l'entité créée.
     *
     * @param array<string, mixed> $data Données du livre.
     *
     * @return Book Livre créé.
     *
     * @throws \RuntimeException Si le livre créé ne peut pas être retrouvé.
     */
    public function create(array $data): Book
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (
                isbn,
                titre,
                auteur,
                description,
                date_publication,
                quantite,
                categorie_id,
                couverture
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            RETURNING id'
        );

        $stmt->execute([
            $data['isbn'],
            $data['titre'],
            $data['auteur'],
            $data['description'] ?? '',
            $data['date_publication'] ?? null,
            $data['quantite'],
            $data['categorie_id'] ?? null,
            $data['couverture'] ?? null,
        ]);

        $id = (int) $stmt->fetchColumn();

        return $this->findById($id)
            ?? throw new \RuntimeException(
                'Livre introuvable après création'
            );
    }

    /**
     * Met à jour les informations d'un livre existant.
     *
     * @param int                  $id   Identifiant du livre.
     * @param array<string, mixed> $data Nouvelles données du livre.
     */
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books
             SET isbn = ?,
                 titre = ?,
                 auteur = ?,
                 description = ?,
                 date_publication = ?,
                 quantite = ?,
                 categorie_id = ?,
                 couverture = ?
             WHERE id = ?'
        );

        $stmt->execute([
            $data['isbn'],
            $data['titre'],
            $data['auteur'],
            $data['description'] ?? '',
            $data['date_publication'] ?? null,
            $data['quantite'],
            $data['categorie_id'] ?? null,
            $data['couverture'] ?? null,
            $id,
        ]);
    }

    /**
     * Supprime un livre à partir de son identifiant.
     *
     * @param int $id Identifiant du livre.
     */
    public function delete(int $id): void
    {
        $this->pdo
            ->prepare('DELETE FROM books WHERE id = ?')
            ->execute([$id]);
    }

    /**
     * Retourne le nombre total de livres enregistrés.
     *
     * @return int Nombre total de livres.
     */
    public function count(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) FROM books')
            ->fetchColumn();
    }

    /**
     * Retourne le nombre de livres actuellement disponibles.
     *
     * @return int Nombre de livres disponibles.
     */
    public function countAvailable(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) FROM books WHERE quantite > 0')
            ->fetchColumn();
    }

    /**
     * Récupère les livres les plus empruntés.
     *
     * @param int $limit Nombre maximum de livres à retourner.
     *
     * @return Book[]
     */
    public function mostBorrowed(int $limit = 5): array
    {
        $stmt = $this->pdo->query(
            'SELECT b.*,
                    c.libelle AS categorie_libelle,
                    COUNT(bo.id) AS total_emprunts
             FROM books b
             LEFT JOIN categories c ON c.id = b.categorie_id
             LEFT JOIN borrows bo ON bo.book_id = b.id
             GROUP BY b.id, c.libelle
             ORDER BY total_emprunts DESC, b.titre
             LIMIT ' . (int) $limit
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Diminue le stock disponible d'un livre d'une unité.
     *
     * @param int $id Identifiant du livre.
     */
    public function decrementStock(int $id): void
    {
        $this->pdo
            ->prepare(
                'UPDATE books
                 SET quantite = quantite - 1
                 WHERE id = ?'
            )
            ->execute([$id]);
    }

    /**
     * Augmente le stock disponible d'un livre d'une unité.
     *
     * @param int $id Identifiant du livre.
     */
    public function incrementStock(int $id): void
    {
        $this->pdo
            ->prepare(
                'UPDATE books
                 SET quantite = quantite + 1
                 WHERE id = ?'
            )
            ->execute([$id]);
    }

    /**
     * Transforme les résultats SQL en instances du modèle Book.
     *
     * @param array[] $rows Résultats bruts provenant de la base de données.
     *
     * @return Book[]
     */
    private function hydrate(array $rows): array
    {
        return array_map(Book::fromRow(...), $rows);
    }
}