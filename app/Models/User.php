<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Représente un utilisateur de la bibliothèque.
 *
 * Contient les informations personnelles, les informations de connexion,
 * le rôle associé et les données statistiques liées aux emprunts.
 */
class User
{
    /**
     * @param int         $id             Identifiant de l'utilisateur.
     * @param string      $nom            Nom de famille.
     * @param string      $prenom         Prénom.
     * @param string      $email          Adresse e-mail.
     * @param string      $password       Mot de passe haché.
     * @param string|null $telephone      Numéro de téléphone.
     * @param int         $roleId         Identifiant du rôle.
     * @param string      $role            Libellé du rôle.
     * @param string      $dateCreation   Date de création du compte.
     * @param int         $totalEmprunts  Nombre total d'emprunts.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $nom,
        public readonly string $prenom,
        public readonly string $email,
        public readonly string $password,
        public readonly ?string $telephone,
        public readonly int $roleId,
        public readonly string $role,
        public readonly string $dateCreation,
        public readonly int $totalEmprunts = 0,
    ) {}

    /**
     * Construit une instance de User à partir d'une ligne
     * provenant de la base de données.
     *
     * @param array<string, mixed> $row Données issues de la base de données.
     *
     * @return self Instance de User.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            nom: $row['nom'],
            prenom: $row['prenom'],
            email: $row['email'],
            password: $row['password'],
            telephone: $row['telephone'] ?? null,
            roleId: (int) $row['role_id'],
            role: $row['role_libelle'],
            dateCreation: $row['date_creation'],
            totalEmprunts: (int) ($row['total_emprunts'] ?? 0),
        );
    }

    /**
     * Retourne le nom complet de l'utilisateur.
     *
     * @return string Nom complet composé du prénom et du nom.
     */
    public function nomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}