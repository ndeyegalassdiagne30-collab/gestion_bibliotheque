<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\BorrowRepositoryInterface;
use App\Models\Borrow;
use PDO;

/**
 * Repository chargé de la gestion des emprunts en base de données.
 *
 * Fournit les opérations de consultation, de création et de suivi
 * des emprunts ainsi que les statistiques associées.
 */
class BorrowRepository implements BorrowRepositoryInterface
{
    /**
     * Requête de base permettant de récupérer les emprunts avec
     * les informations de l'utilisateur et du livre associés.
     */
    private const SELECT_WITH_JOINS = <<<'SQL'
        SELECT bo.*,
               u.nom AS user_nom,
               u.prenom AS user_prenom,
               b.titre AS book_titre
        FROM borrows bo
        JOIN users u ON u.id = bo.user_id
        JOIN books b ON b.id = bo.book_id
        SQL;

    /**
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Récupère l'ensemble des emprunts, du plus récent au plus ancien.
     *
     * @return Borrow[]
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_JOINS
            . ' ORDER BY bo.date_emprunt DESC'
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Récupère les emprunts actuellement en cours.
     *
     * @return Borrow[]
     */
    public function current(): array
    {
        $stmt = $this->pdo->query(
            self::SELECT_WITH_JOINS
            . " WHERE bo.statut = 'en_cours'
              ORDER BY bo.date_emprunt DESC"
        );

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Recherche un emprunt à partir de son identifiant.
     *
     * @param int $id Identifiant de l'emprunt.
     *
     * @return Borrow|null L'emprunt trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Borrow
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_JOINS . ' WHERE bo.id = ?'
        );

        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row === false
            ? null
            : Borrow::fromRow($row);
    }

    /**
     * Crée un nouvel emprunt avec une durée de 21 jours.
     *
     * @param int $userId Identifiant de l'utilisateur.
     * @param int $bookId Identifiant du livre.
     *
     * @return Borrow Emprunt créé.
     *
     * @throws \RuntimeException Si l'emprunt créé ne peut pas être retrouvé.
     */
    public function create(int $userId, int $bookId): Borrow
    {
        $dateEmprunt = date('Y-m-d');
        $dateRetourPrevue = date(
            'Y-m-d',
            strtotime('+21 days')
        );

        $stmt = $this->pdo->prepare(
            "INSERT INTO borrows (
                user_id,
                book_id,
                date_emprunt,
                date_retour_prevue,
                statut
            )
            VALUES (?, ?, ?, ?, 'en_cours')
            RETURNING id"
        );

        $stmt->execute([
            $userId,
            $bookId,
            $dateEmprunt,
            $dateRetourPrevue,
        ]);

        $id = (int) $stmt->fetchColumn();

        return $this->findById($id)
            ?? throw new \RuntimeException(
                'Emprunt introuvable après création'
            );
    }

    /**
     * Enregistre le retour d'un emprunt.
     *
     * La date du jour est enregistrée comme date effective du retour
     * et le statut passe à "retourne".
     *
     * @param int $id Identifiant de l'emprunt.
     */
    public function markReturned(int $id): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE borrows
             SET date_retour = ?,
                 statut = 'retourne'
             WHERE id = ?"
        );

        $stmt->execute([
            date('Y-m-d'),
            $id,
        ]);
    }

    /**
     * Retourne le nombre total d'emprunts actuellement en cours.
     *
     * @return int Nombre d'emprunts actifs.
     */
    public function countActive(): int
    {
        return (int) $this->pdo
            ->query(
                "SELECT COUNT(*)
                 FROM borrows
                 WHERE statut = 'en_cours'"
            )
            ->fetchColumn();
    }

    /**
     * Retourne le nombre total d'emprunts terminés.
     *
     * @return int Nombre d'emprunts retournés.
     */
    public function countReturned(): int
    {
        return (int) $this->pdo
            ->query(
                "SELECT COUNT(*)
                 FROM borrows
                 WHERE statut = 'retourne'"
            )
            ->fetchColumn();
    }

    /**
     * Retourne le nombre d'emprunts actifs d'un utilisateur.
     *
     * @param int $userId Identifiant de l'utilisateur.
     *
     * @return int Nombre d'emprunts actifs.
     */
    public function countActiveByUser(int $userId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM borrows
             WHERE user_id = ?
             AND statut = 'en_cours'"
        );

        $stmt->execute([$userId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Vérifie si un utilisateur possède déjà un emprunt actif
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
    ): bool {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM borrows
             WHERE user_id = ?
             AND book_id = ?
             AND statut = 'en_cours'"
        );

        $stmt->execute([
            $userId,
            $bookId,
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Récupère l'historique des emprunts d'un utilisateur.
     *
     * @param int $userId Identifiant de l'utilisateur.
     *
     * @return Borrow[]
     */
    public function byUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            self::SELECT_WITH_JOINS
            . ' WHERE bo.user_id = ?
               ORDER BY bo.date_emprunt DESC'
        );

        $stmt->execute([$userId]);

        return $this->hydrate($stmt->fetchAll());
    }

    /**
     * Transforme les résultats SQL en instances du modèle Borrow.
     *
     * @param array[] $rows Résultats bruts provenant de la base de données.
     *
     * @return Borrow[]
     */
    private function hydrate(array $rows): array
    {
        return array_map(Borrow::fromRow(...), $rows);
    }
}