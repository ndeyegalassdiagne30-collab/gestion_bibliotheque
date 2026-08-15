<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Interfaces\CategoryRepositoryInterface;
use Core\View;
use Exceptions\ValidationException;

/**
 * Contrôleur responsable de la gestion des catégories.
 *
 * Gère l'affichage, la création, la modification et la suppression
 * des catégories de livres.
 */
class CategoryController extends Controller
{
    /**
     * Initialise le contrôleur avec le repository des catégories.
     *
     * @param CategoryRepositoryInterface $categories Repository des catégories.
     */
    public function __construct(
        private CategoryRepositoryInterface $categories
    ) {}

    /**
     * Affiche la liste des catégories.
     *
     * @return string Vue contenant les catégories.
     */
    public function index(): string
    {
        return View::render('categories/index', [
            'title'      => 'Catégories',
            'categories' => $this->categories->all(),
        ]);
    }

    /**
     * Affiche le formulaire de création d'une catégorie.
     *
     * @return string Vue du formulaire de création.
     */
    public function create(): string
    {
        return View::render(
            'categories/create',
            ['title' => 'Nouvelle catégorie']
        );
    }

    /**
     * Enregistre une nouvelle catégorie.
     *
     * Vérifie que le libellé est renseigné avant de transmettre
     * les données au repository.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function store(): never
    {
        try {
            // Récupère et nettoie le libellé fourni par le formulaire.
            $libelle = trim((string) $this->value('libelle'));

            // Le libellé est obligatoire pour créer une catégorie.
            if ($libelle === '') {
                throw new ValidationException(
                    'Le libellé est obligatoire.'
                );
            }

            $this->categories->create([
                'libelle'     => $libelle,
                'description' => trim(
                    (string) $this->value('description', '')
                ),
            ]);

            flash('success', 'Catégorie créée avec succès.');

            View::redirect('/categories');
        } catch (ValidationException $e) {
            // Retourne au formulaire lorsque les données sont invalides.
            flash('error', $e->getMessage());

            View::redirectBack('/categories/create');
        }
    }

    /**
     * Affiche le formulaire de modification d'une catégorie.
     *
     * @param int $id Identifiant de la catégorie.
     *
     * @return string Vue du formulaire de modification.
     */
    public function edit(int $id): string
    {
        $category = $this->categories->findById($id);

        // Retourne une erreur 404 si la catégorie n'existe pas.
        if ($category === null) {
            http_response_code(404);

            return View::render(
                'errors/404',
                ['title' => 'Catégorie introuvable'],
                null
            );
        }

        return View::render('categories/edit', [
            'title'    => 'Modifier une catégorie',
            'category' => $category,
        ]);
    }

    /**
     * Met à jour une catégorie existante.
     *
     * @param int $id Identifiant de la catégorie à modifier.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function update(int $id): never
    {
        try {
            // Récupère et nettoie le nouveau libellé.
            $libelle = trim((string) $this->value('libelle'));

            // Le libellé ne peut pas être vide.
            if ($libelle === '') {
                throw new ValidationException(
                    'Le libellé est obligatoire.'
                );
            }

            $this->categories->update($id, [
                'libelle'     => $libelle,
                'description' => trim(
                    (string) $this->value('description', '')
                ),
            ]);

            flash('success', 'Catégorie modifiée avec succès.');

            View::redirect('/categories');
        } catch (ValidationException $e) {
            // Retourne au formulaire avec le message d'erreur.
            flash('error', $e->getMessage());

            View::redirectBack('/categories/' . $id . '/edit');
        }
    }

    /**
     * Supprime une catégorie.
     *
     * @param int $id Identifiant de la catégorie à supprimer.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function delete(int $id): never
    {
        $this->categories->delete($id);

        flash('success', 'Catégorie supprimée.');

        View::redirect('/categories');
    }
}