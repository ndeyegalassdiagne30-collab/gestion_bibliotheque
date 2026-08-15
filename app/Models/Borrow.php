<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Représente un emprunt effectué dans la bibliothèque.
 *
 * Contient les informations relatives à l'emprunt, à l'utilisateur
 * et au livre concernés, ainsi que son état actuel.
 */
class Borrow
{
    /**
     * Statut indiquant qu'un emprunt est toujours en cours.
     */
    public const STATUT_EN_COURS = 'en_cours';

    /**
     * Statut indiquant qu'un emprunt a été retourné.
     */
    public const STATUT_RETOURNE = 'retourne';

    /**
     * @param int         $id                 Identifiant de l'emprunt.
     * @param int         $userId             Identifiant de l'utilisateur.
     * @param int         $bookId             Identifiant du livre.
     * @param string      $dateEmprunt        Date de l'emprunt.
     * @param string      $dateRetourPrevue   Date prévue pour le retour.
     * @param string|null $dateRetour         Date effective du retour.
     * @param string      $statut             Statut actuel de l'emprunt.
     * @param string|null $userNom            Nom de l'utilisateur.
     * @param string|null $userPrenom         Prénom de l'utilisateur.
     * @param string|null $bookTitre          Titre du livre.
     */
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly int $bookId,
        public readonly string $dateEmprunt,
        public readonly string $dateRetourPrevue,
        public readonly ?string $dateRetour,
        public readonly string $statut,
        public readonly ?string $userNom = null,
        public readonly ?string $userPrenom = null,
        public readonly ?string $bookTitre = null,
    ) {}

    /**
     * Construit une instance de Borrow à partir d'une ligne
     * provenant de la base de données.
     *
     * @param array<string, mixed> $row Données issues de la base de données.
     *
     * @return self Instance de Borrow.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            userId: (int) $row['user_id'],
            bookId: (int) $row['book_id'],
            dateEmprunt: $row['date_emprunt'],
            dateRetourPrevue: $row['date_retour_prevue'],
            dateRetour: $row['date_retour'],
            statut: $row['statut'],
            userNom: $row['user_nom'] ?? null,
            userPrenom: $row['user_prenom'] ?? null,
            bookTitre: $row['book_titre'] ?? null,
        );
    }

    /**
     * Vérifie si l'emprunt est toujours en cours.
     *
     * @return bool True si l'emprunt est en cours, sinon false.
     */
    public function estEnCours(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    /**
     * Vérifie si la date prévue de retour est dépassée.
     *
     * Un emprunt retourné ne peut pas être considéré comme en retard.
     *
     * @return bool True si l'emprunt est en cours et en retard, sinon false.
     */
    public function estEnRetard(): bool
    {
        return $this->estEnCours()
            && $this->dateRetourPrevue < date('Y-m-d');
    }
}