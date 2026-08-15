<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Interfaces\BookRepositoryInterface;
use App\Interfaces\CategoryRepositoryInterface;
use App\Services\BookService;
use App\Services\UploadService;
use Core\View;
use Exceptions\ValidationException;

/**
 * Contrôleur responsable de la gestion des livres.
 *
 * Gère l'affichage du catalogue, la recherche, la consultation,
 * la création, la modification et la suppression des livres.
 *
 * La validation et les règles métier sont déléguées au BookService,
 * tandis que la gestion des fichiers est assurée par UploadService.
 */
class BookController extends Controller
{
    /**
     * Initialise le contrôleur avec ses dépendances.
     *
     * @param BookRepositoryInterface     $books       Repository des livres.
     * @param CategoryRepositoryInterface $categories  Repository des catégories.
     * @param BookService                 $bookService Service métier des livres.
     * @param UploadService               $uploads     Service de gestion des fichiers.
     */
    public function __construct(
        private BookRepositoryInterface $books,
        private CategoryRepositoryInterface $categories,
        private BookService $bookService,
        private UploadService $uploads,
    ) {}

    /**
     * Affiche le catalogue des livres.
     *
     * Les résultats peuvent être filtrés par terme de recherche,
     * catégorie ou disponibilité.
     *
     * @return string Vue du catalogue.
     */
    public function index(): string
    {
        $term = trim((string) $this->value('q', ''));
        $categoryId = $this->value('categorie');
        $filter = (string) $this->value('dispo', 'all');

        // Convertit l'identifiant de catégorie en entier lorsque
        // celui-ci est fourni dans la requête.
        $categoryId = ($categoryId !== null && $categoryId !== '')
            ? (int) $categoryId
            : null;

        // Priorité à la recherche lorsqu'un terme ou une catégorie
        // est fourni.
        if ($term !== '' || $categoryId !== null) {
            $books = $this->books->search($term, $categoryId);
        } elseif ($filter === 'disponible') {
            $books = $this->books->findAvailable();
        } elseif ($filter === 'indisponible') {
            $books = $this->books->findUnavailable();
        } else {
            $books = $this->books->all();
        }

        return View::render('books/index', [
            'title'      => 'Catalogue des livres',
            'books'      => $books,
            'categories' => $this->categories->all(),
            'term'       => $term,
            'categoryId' => $categoryId,
            'filter'     => $filter,
        ]);
    }

    /**
     * Affiche les détails d'un livre.
     *
     * @param int $id Identifiant du livre.
     *
     * @return string Vue contenant les informations du livre.
     */
    public function show(int $id): string
    {
        $book = $this->books->findById($id);

        // Retourne une erreur 404 si le livre demandé n'existe pas.
        if ($book === null) {
            http_response_code(404);

            return View::render(
                'errors/404',
                ['title' => 'Livre introuvable'],
                null
            );
        }

        return View::render('books/show', [
            'title' => $book->titre,
            'book'  => $book,
        ]);
    }

    /**
     * Affiche le formulaire de création d'un nouveau livre.
     *
     * @return string Vue du formulaire de création.
     */
    public function create(): string
    {
        return View::render('books/create', [
            'title'      => 'Nouveau livre',
            'categories' => $this->categories->all(),
        ]);
    }

    /**
     * Enregistre un nouveau livre.
     *
     * Les données sont récupérées depuis la requête, puis validées
     * par le service métier avant leur enregistrement en base.
     *
     * La couverture éventuelle est traitée par UploadService.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function store(): never
    {
        try {
            // Récupération et préparation des données du formulaire.
            $data = $this->bookInput();

            // Gestion de la couverture du livre.
            $data['couverture'] = $this->uploads->upload(
                $_FILES['couverture'] ?? []
            );

            // Création du livre après validation des données.
            $this->bookService->create($data);

            flash('success', 'Livre ajouté au catalogue.');

            View::redirect('/books');
        } catch (ValidationException $e) {
            // Retour au formulaire en cas d'erreur de validation.
            flash('error', $e->getMessage());

            View::redirectBack('/books/create');
        }
    }

    /**
     * Affiche le formulaire de modification d'un livre.
     *
     * @param int $id Identifiant du livre.
     *
     * @return string Vue du formulaire de modification.
     */
    public function edit(int $id): string
    {
        $book = $this->books->findById($id);

        // Vérifie que le livre existe avant d'afficher le formulaire.
        if ($book === null) {
            http_response_code(404);

            return View::render(
                'errors/404',
                ['title' => 'Livre introuvable'],
                null
            );
        }

        return View::render('books/edit', [
            'title'      => 'Modifier un livre',
            'book'       => $book,
            'categories' => $this->categories->all(),
        ]);
    }

    /**
     * Met à jour un livre existant.
     *
     * Une nouvelle couverture peut être envoyée. Si aucune nouvelle
     * couverture n'est fournie, celle déjà enregistrée est conservée.
     *
     * @param int $id Identifiant du livre à modifier.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function update(int $id): never
    {
        try {
            $data = $this->bookInput();

            // Tente de récupérer une nouvelle couverture.
            $couverture = $this->uploads->upload(
                $_FILES['couverture'] ?? []
            );

            // Remplace l'ancienne couverture uniquement si une nouvelle
            // image a effectivement été envoyée.
            if ($couverture !== null) {
                $data['couverture'] = $couverture;
            }

            $this->bookService->update($id, $data);

            flash('success', 'Livre modifié avec succès.');

            View::redirect('/books');
        } catch (ValidationException $e) {
            // Retour au formulaire avec le message de validation.
            flash('error', $e->getMessage());

            View::redirectBack('/books/' . $id . '/edit');
        }
    }

    /**
     * Supprime un livre du catalogue.
     *
     * @param int $id Identifiant du livre à supprimer.
     *
     * @return never Cette méthode effectue toujours une redirection.
     */
    public function delete(int $id): never
    {
        $this->books->delete($id);

        flash('success', 'Livre supprimé.');

        View::redirect('/books');
    }

    /**
     * Récupère et normalise les données du formulaire d'un livre.
     *
     * Cette méthode centralise la récupération des champs afin d'éviter
     * de répéter le même traitement dans store() et update().
     *
     * @return array<string, mixed> Données préparées du livre.
     */
    private function bookInput(): array
    {
        return [
            'isbn'             => trim((string) $this->value('isbn')),
            'titre'            => trim((string) $this->value('titre')),
            'auteur'           => trim((string) $this->value('auteur')),
            'description'      => trim(
                (string) $this->value('description', '')
            ),
            'date_publication' => $this->value('date_publication') ?: null,
            'quantite'         => (int) $this->value('quantite', 0),
            'categorie_id'     => (int) (
                $this->value('categorie_id') ?: 0
            ),
        ];
    }
}