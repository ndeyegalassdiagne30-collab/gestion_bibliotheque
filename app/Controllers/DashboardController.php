<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\StatisticsService;
use Core\View;

/**
 * Contrôleur responsable de l'affichage du tableau de bord.
 *
 * Récupère les statistiques générales de l'application et les transmet
 * à la vue du tableau de bord.
 */
class DashboardController extends Controller
{
    /**
     * Initialise le contrôleur avec le service de statistiques.
     *
     * @param StatisticsService $statistics Service chargé de calculer
     *                                     les statistiques du tableau de bord.
     */
    public function __construct(
        private StatisticsService $statistics
    ) {}

    /**
     * Affiche le tableau de bord de l'application.
     *
     * Récupère les statistiques via StatisticsService puis les transmet
     * à la vue afin qu'elles puissent être affichées à l'utilisateur.
     *
     * @return string Vue du tableau de bord.
     */
    public function index(): string
    {
        return View::render('dashboard/index', [
            'title' => 'Tableau de bord',
            'stats' => $this->statistics->dashboard(),
        ]);
    }
}