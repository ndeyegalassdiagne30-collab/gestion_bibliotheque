<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;
use Core\View;

/**
 * Contrôleur responsable de l'authentification des utilisateurs.
 *
 * Gère l'affichage de la page de connexion ainsi que les opérations
 * de connexion et de déconnexion.
 */
class AuthController extends Controller
{
    /**
     * @param AuthService $auth Service chargé de gérer l'authentification.
     */
    public function __construct(private AuthService $auth) {}

    /**
     * Affiche le formulaire de connexion.
     *
     * @return string Vue contenant le formulaire de connexion.
     */
    public function showLogin(): string
    {
        return View::render(
            'auth/login',
            ['title' => 'Connexion']
        );
    }

    /**
     * Traite la tentative de connexion d'un utilisateur.
     *
     * Récupère les informations saisies dans le formulaire puis délègue
     * la vérification des identifiants au service d'authentification.
     *
     * En cas de succès, l'utilisateur est redirigé vers l'accueil.
     * En cas d'échec, il est redirigé vers le formulaire de connexion
     * avec un message d'erreur.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function login(): never
    {
        $email = trim((string) $this->value('email', ''));
        $password = (string) $this->value('password', '');
        $remember = (bool) $this->value('remember', false);

        // Vérifie les identifiants et crée la session utilisateur.
        if ($this->auth->attempt($email, $password, $remember)) {
            flash('success', 'Bienvenue ! Vous êtes connecté.');

            View::redirect('/');
        }

        // Les identifiants sont incorrects.
        flash('error', 'Identifiants incorrects.');

        View::redirect('/login');
    }

    /**
     * Déconnecte l'utilisateur actuellement authentifié.
     *
     * Supprime les informations d'authentification puis redirige
     * l'utilisateur vers la page de connexion.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function logout(): never
    {
        $this->auth->logout();

        flash('success', 'Vous êtes déconnecté.');

        View::redirect('/login');
    }
}