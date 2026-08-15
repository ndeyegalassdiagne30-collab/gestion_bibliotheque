<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\BookRepositoryInterface;
use App\Interfaces\BorrowRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;

/**
 * Service responsable du calcul des statistiques
 * affichées sur le tableau de bord.
 *
 * Il centralise la récupération des indicateurs provenant
 * des livres, des utilisateurs et des emprunts.
 */
class StatisticsService
{
    /**
     * Initialise le service avec les repositories nécessaires
     * à la récupération des différentes statistiques.
     */
    public function __construct(
        private BookRepositoryInterface $books,
        private UserRepositoryInterface $users,
        private BorrowRepositoryInterface $borrows,
    ) {}

    /**
     * Récupère l'ensemble des statistiques nécessaires
     * à l'affichage du tableau de bord.
     *
     * Les statistiques comprennent notamment :
     * - le nombre total de livres ;
     * - le nombre de livres disponibles ;
     * - le nombre total d'utilisateurs ;
     * - le nombre d'emprunts en cours ;
     * - le nombre d'emprunts retournés ;
     * - les livres les plus empruntés ;
     * - les lecteurs les plus actifs.
     *
     * @return array<string, int|array> Données statistiques du tableau de bord.
     */
    public function dashboard(): array
    {
        return [
            'total_livres'          => $this->books->count(),
            'livres_disponibles'    => $this->books->countAvailable(),
            'total_utilisateurs'    => $this->users->count(),
            'emprunts_en_cours'     => $this->borrows->countActive(),
            'emprunts_retournes'    => $this->borrows->countReturned(),
            'livres_plus_empruntes' => $this->books->mostBorrowed(5),
            'lecteurs_plus_actifs'  => $this->users->mostActive(5),
        ];
    }
}