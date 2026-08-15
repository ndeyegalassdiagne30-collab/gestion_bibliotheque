<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\BookRepositoryInterface;
use App\Interfaces\BorrowRepositoryInterface;
use App\Models\Borrow;
use Exceptions\BusinessException;
use Exceptions\NotFoundException;

/**
 * Service responsable de la gestion métier des emprunts.
 *
 * Il applique les règles liées aux emprunts et aux retours de livres,
 * notamment les limites d'emprunt, la disponibilité des livres et
 * la gestion du stock.
 */
class BorrowService
{
    /**
     * Nombre maximum de livres qu'un utilisateur peut
     * emprunter simultanément.
     */
    public const MAX_EMPRUNTS = 3;

    /**
     * Durée maximale d'un emprunt, exprimée en jours.
     */
    public const DUREE_JOURS = 21;

    /**
     * Initialise le service avec les repositories nécessaires
     * à la gestion des emprunts et des livres.
     */
    public function __construct(
        private BorrowRepositoryInterface $borrows,
        private BookRepositoryInterface $books,
    ) {}

    /**
     * Enregistre un nouvel emprunt après vérification
     * de l'ensemble des règles métier.
     *
     * Vérifie notamment :
     * - que le livre existe ;
     * - que le livre est disponible ;
     * - que l'utilisateur n'a pas atteint sa limite d'emprunts ;
     * - que l'utilisateur n'a pas déjà emprunté ce livre.
     *
     * Le stock du livre est ensuite décrémenté et l'emprunt
     * est enregistré en base de données.
     *
     * @param int $userId Identifiant de l'utilisateur.
     * @param int $bookId Identifiant du livre à emprunter.
     * @return Borrow L'emprunt nouvellement créé.
     *
     * @throws NotFoundException Si le livre n'existe pas.
     * @throws BusinessException Si une règle métier empêche l'emprunt.
     */
    public function borrow(int $userId, int $bookId): Borrow
    {
        $book = $this->books->findById($bookId);

        if ($book === null) {
            throw new NotFoundException('Livre introuvable.');
        }

        if (!$book->disponible()) {
            throw new BusinessException("Ce livre n'est pas disponible.");
        }

        if ($this->borrows->countActiveByUser($userId) >= self::MAX_EMPRUNTS) {
            throw new BusinessException(sprintf(
                'Vous ne pouvez pas emprunter plus de %d livres simultanément.',
                self::MAX_EMPRUNTS
            ));
        }

        if ($this->borrows->hasActiveForUserAndBook($userId, $bookId)) {
            throw new BusinessException('Vous avez déjà emprunté ce livre.');
        }

        $this->books->decrementStock($bookId);

        return $this->borrows->create($userId, $bookId);
    }

    /**
     * Enregistre le retour d'un livre.
     *
     * Vérifie que l'emprunt existe et qu'il est toujours en cours.
     * Le statut de l'emprunt est ensuite mis à jour et le stock
     * du livre est rétabli.
     *
     * @param int $borrowId Identifiant de l'emprunt.
     *
     * @throws NotFoundException Si l'emprunt n'existe pas ou a déjà été retourné.
     */
    public function return(int $borrowId): void
    {
        $borrow = $this->borrows->findById($borrowId);

        if ($borrow === null || !$borrow->estEnCours()) {
            throw new NotFoundException('Emprunt introuvable ou déjà retourné.');
        }

        $this->borrows->markReturned($borrowId);
        $this->books->incrementStock($borrow->bookId);
    }
}