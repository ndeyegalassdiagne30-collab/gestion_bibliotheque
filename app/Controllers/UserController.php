<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Interfaces\UserRepositoryInterface;
use Core\View;
use Exceptions\ValidationException;

/**
 * Contrôleur responsable de la gestion des utilisateurs.
 *
 * Permet d'afficher, rechercher, créer, modifier et supprimer
 * les utilisateurs de l'application.
 */
class UserController extends Controller
{
    /**
     * Initialise le contrôleur avec le repository des utilisateurs.
     *
     * @param UserRepositoryInterface $users Repository permettant
     *                                       d'accéder aux utilisateurs.
     */
    public function __construct(
        private UserRepositoryInterface $users
    ) {}

    /**
     * Affiche la liste des utilisateurs.
     *
     * Si un terme de recherche est fourni, seuls les utilisateurs
     * correspondants sont récupérés.
     *
     * @return string Vue de la liste des utilisateurs.
     */
    public function index(): string
    {
        // Récupère et nettoie le terme de recherche.
        $term = trim((string) $this->value('q', ''));

        // Effectue une recherche uniquement lorsqu'un terme est fourni.
        $users = $term === ''
            ? $this->users->all()
            : $this->users->search($term);

        return View::render('users/index', [
            'title' => 'Utilisateurs',
            'users' => $users,
            'term'  => $term,
        ]);
    }

    /**
     * Affiche le formulaire de création d'un utilisateur.
     *
     * Récupère également la liste des rôles disponibles afin de
     * permettre leur sélection dans le formulaire.
     *
     * @return string Vue du formulaire de création.
     */
    public function create(): string
    {
        return View::render('users/create', [
            'title' => 'Nouvel utilisateur',
            'roles' => $this->users->roles(),
        ]);
    }

    /**
     * Enregistre un nouvel utilisateur.
     *
     * Les données sont validées avant leur enregistrement.
     * Le mot de passe est haché avant d'être transmis au repository.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function store(): never
    {
        try {
            // Vérifie la validité des données du formulaire.
            $this->validateInput();

            $this->users->create([
                'nom' => trim((string) $this->value('nom')),

                'prenom' => trim(
                    (string) $this->value('prenom')
                ),

                'email' => trim(
                    (string) $this->value('email')
                ),

                // Le mot de passe n'est jamais enregistré en clair.
                'password' => password_hash(
                    (string) $this->value('password'),
                    PASSWORD_DEFAULT
                ),

                'telephone' => $this->value('telephone') ?: null,

                'role_id' => (int) $this->value('role_id'),
            ]);

            flash('success', 'Utilisateur créé avec succès.');

            View::redirect('/users');
        } catch (ValidationException $e) {
            // Retourne au formulaire avec le message d'erreur.
            flash('error', $e->getMessage());

            View::redirectBack('/users/create');
        }
    }

    /**
     * Affiche le formulaire de modification d'un utilisateur.
     *
     * @param int $id Identifiant de l'utilisateur.
     *
     * @return string Vue du formulaire de modification.
     */
    public function edit(int $id): string
    {
        $user = $this->users->findById($id);

        // Retourne une erreur 404 si l'utilisateur n'existe pas.
        if ($user === null) {
            http_response_code(404);

            return View::render(
                'errors/404',
                ['title' => 'Utilisateur introuvable'],
                null
            );
        }

        return View::render('users/edit', [
            'title' => 'Modifier un utilisateur',
            'user'  => $user,
            'roles' => $this->users->roles(),
        ]);
    }

    /**
     * Met à jour les informations d'un utilisateur.
     *
     * Le mot de passe n'est modifié que si un nouveau mot de passe
     * a été fourni dans le formulaire.
     *
     * @param int $id Identifiant de l'utilisateur à modifier.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function update(int $id): never
    {
        try {
            // Vérifie la validité des informations saisies.
            $this->validateInput();

            $this->users->update($id, [
                'nom' => trim(
                    (string) $this->value('nom')
                ),

                'prenom' => trim(
                    (string) $this->value('prenom')
                ),

                'email' => trim(
                    (string) $this->value('email')
                ),

                'telephone' => $this->value('telephone') ?: null,

                'role_id' => (int) $this->value('role_id'),
            ]);

            // Le mot de passe est optionnel lors d'une modification.
            $password = (string) $this->value('password', '');

            if ($password !== '') {
                $this->users->updatePassword($id, $password);
            }

            flash('success', 'Utilisateur modifié avec succès.');

            View::redirect('/users');
        } catch (ValidationException $e) {
            // Retourne au formulaire avec le message d'erreur.
            flash('error', $e->getMessage());

            View::redirectBack('/users/' . $id . '/edit');
        }
    }

    /**
     * Supprime un utilisateur.
     *
     * @param int $id Identifiant de l'utilisateur à supprimer.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function delete(int $id): never
    {
        $this->users->delete($id);

        flash('success', 'Utilisateur supprimé.');

        View::redirect('/users');
    }

    /**
     * Valide les données principales d'un utilisateur.
     *
     * Vérifie que le nom et le prénom sont renseignés et que
     * l'adresse e-mail possède un format valide.
     *
     * @throws ValidationException Si une donnée est invalide.
     */
    private function validateInput(): void
    {
        // Le nom et le prénom sont obligatoires.
        if (
            trim((string) $this->value('nom')) === ''
            || trim((string) $this->value('prenom')) === ''
        ) {
            throw new ValidationException(
                'Le nom et le prénom sont obligatoires.'
            );
        }

        // Vérifie que l'adresse e-mail respecte un format valide.
        if (
            !filter_var(
                (string) $this->value('email'),
                FILTER_VALIDATE_EMAIL
            )
        ) {
            throw new ValidationException(
                "L'adresse e-mail est invalide."
            );
        }
    }
}