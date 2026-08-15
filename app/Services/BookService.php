<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\BookRepositoryInterface;
use App\Models\Book;
use Exceptions\ValidationException;

/**
 * Service responsable de la gestion métier des livres.
 *
 * Il centralise les règles de validation et délègue la
 * persistance des données au dépôt BookRepository.
 */
class BookService
{
    /**
     * Initialise le service avec le dépôt permettant
     * d'accéder aux données des livres.
     */
    public function __construct(private BookRepositoryInterface $books) {}

    /**
     * Valide et crée un nouveau livre.
     *
     * Les données sont normalisées avant d'être transmises
     * au repository pour leur enregistrement en base de données.
     *
     * @param array $data Données du livre à créer.
     * @return Book Le livre nouvellement créé.
     *
     * @throws ValidationException Si une donnée obligatoire est invalide.
     */
    public function create(array $data): Book
    {
        $this->validate($data);

        return $this->books->create([
            'isbn'             => $data['isbn'],
            'titre'            => $data['titre'],
            'auteur'           => $data['auteur'],
            'description'      => $data['description'] ?? '',
            'date_publication' => $data['date_publication'] ?? null,
            'quantite'         => max(0, (int) $data['quantite']),
            'categorie_id'     => $data['categorie_id'] ?: null,
            'couverture'       => $data['couverture'] ?? null,
        ]);
    }

    /**
     * Valide et met à jour les informations d'un livre.
     *
     * @param int   $id   Identifiant du livre à modifier.
     * @param array $data Nouvelles données du livre.
     *
     * @throws ValidationException Si une donnée obligatoire est invalide.
     */
    public function update(int $id, array $data): void
    {
        $this->validate($data);

        $this->books->update($id, [
            'isbn'             => $data['isbn'],
            'titre'            => $data['titre'],
            'auteur'           => $data['auteur'],
            'description'      => $data['description'] ?? '',
            'date_publication' => $data['date_publication'] ?? null,
            'quantite'         => max(0, (int) $data['quantite']),
            'categorie_id'     => $data['categorie_id'] ?: null,
            'couverture'       => $data['couverture'] ?? null,
        ]);
    }

    /**
     * Vérifie que les informations essentielles d'un livre
     * sont présentes avant sa création ou sa modification.
     *
     * @param array $data Données à contrôler.
     *
     * @throws ValidationException Si un champ obligatoire est vide.
     */
    private function validate(array $data): void
    {
        if (trim($data['isbn']) === '') {
            throw new ValidationException("L'ISBN est obligatoire.");
        }

        if (trim($data['titre']) === '') {
            throw new ValidationException('Le titre est obligatoire.');
        }

        if (trim($data['auteur']) === '') {
            throw new ValidationException("L'auteur est obligatoire.");
        }
    }
}