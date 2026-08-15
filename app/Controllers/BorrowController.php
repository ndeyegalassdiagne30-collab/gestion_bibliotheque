<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Interfaces\BorrowRepositoryInterface;
use App\Services\AuthService;
use App\Services\BorrowService;
use Core\View;

/**
 * Contrôleur responsable de la gestion des emprunts.
 *
 * Permet de consulter les emprunts en cours, de consulter les emprunts
 * d'un utilisateur et de gérer les opérations d'emprunt et de retour.
 *
 * Les règles métier sont déléguées au BorrowService.
 */
class BorrowController extends Controller
{
    /**
     * Initialise le contrôleur avec les services et repositories nécessaires.
     *
     * @param BorrowService              $borrowService Service métier des emprunts.
     * @param BorrowRepositoryInterface  $borrows       Repository des emprunts.
     * @param AuthService                $auth           Service d'authentification.
     */
    public function __construct(
        private BorrowService $borrowService,
        private BorrowRepositoryInterface $borrows,
        private AuthService $auth,
    ) {}

    /**
     * Affiche la liste des emprunts actuellement en cours.
     *
     * Cette page est principalement destinée à la gestion des emprunts
     * par les utilisateurs autorisés.
     *
     * @return string Vue de gestion des emprunts.
     */
    public function index(): string
    {
        return View::render('borrows/index', [
            'title'   => 'Gestion des emprunts',
            'borrows' => $this->borrows->current(),
        ]);
    }

    /**
     * Affiche les emprunts de l'utilisateur actuellement connecté.
     *
     * L'identifiant de l'utilisateur est récupéré à partir du service
     * d'authentification afin d'éviter de dépendre d'une donnée fournie
     * directement par la requête.
     *
     * @return string Vue contenant les emprunts de l'utilisateur.
     */
    public function my(): string
    {
        $userId = (int) $this->auth->id();

        return View::render('borrows/my', [
            'title'   => 'Mes emprunts',
            'borrows' => $this->borrows->byUser($userId),
        ]);
    }

    /**
     * Enregistre un nouvel emprunt pour l'utilisateur connecté.
     *
     * Les règles métier, notamment la disponibilité du livre et les
     * éventuelles restrictions d'emprunt, sont vérifiées par BorrowService.
     *
     * @param int $bookId Identifiant du livre à emprunter.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function store(int $bookId): never
    {
        try {
            // Récupère l'utilisateur actuellement authentifié.
            $userId = (int) $this->auth->id();

            // Délègue la création de l'emprunt au service métier.
            $this->borrowService->borrow($userId, $bookId);

            flash('success', 'Livre emprunté avec succès.');
        } catch (\Exceptions\AppException $e) {
            // Affiche le message correspondant à l'erreur métier rencontrée.
            flash('error', $e->getMessage());
        }

        // Retourne vers la page du livre concerné.
        View::redirect('/books/' . $bookId);
    }

    /**
     * Enregistre le retour d'un livre emprunté.
     *
     * Le BorrowService se charge de vérifier que l'emprunt peut être
     * clôturé et effectue les opérations nécessaires.
     *
     * @param int $borrowId Identifiant de l'emprunt à clôturer.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function update(int $borrowId): never
    {
        try {
            // Enregistre le retour du livre.
            $this->borrowService->return($borrowId);

            flash('success', 'Livre retourné avec succès.');
        } catch (\Exceptions\AppException $e) {
            // Affiche le message correspondant à l'erreur métier.
            flash('error', $e->getMessage());
        }

        // Retourne vers la page de gestion des emprunts.
        View::redirect('/borrows');
    }
}