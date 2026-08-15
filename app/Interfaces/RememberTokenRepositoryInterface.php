<?php

declare(strict_types=1);

namespace App\Interfaces;

/**
 * Contrat du repository chargé de gérer les tokens de connexion persistante.
 *
 * Ces tokens sont utilisés pour permettre à un utilisateur de rester
 * connecté lorsqu'il active l'option « Se souvenir de moi ».
 */
interface RememberTokenRepositoryInterface
{
    /**
     * Enregistre un nouveau token de connexion persistante.
     *
     * @param int    $userId    Identifiant de l'utilisateur associé au token.
     * @param string $tokenHash Empreinte sécurisée du token.
     * @param string $expiresAt Date et heure d'expiration du token.
     */
    public function create(
        int $userId,
        string $tokenHash,
        string $expiresAt
    ): void;

    /**
     * Recherche l'utilisateur associé à un token encore valide.
     *
     * Vérifie que le token existe et que sa date d'expiration
     * n'est pas dépassée.
     *
     * @param string $tokenHash Empreinte du token à rechercher.
     *
     * @return int|null Identifiant de l'utilisateur ou null si le token
     *                  est inexistant ou expiré.
     */
    public function findUserIdByHash(string $tokenHash): ?int;

    /**
     * Supprime un token à partir de son empreinte.
     *
     * @param string $tokenHash Empreinte du token à supprimer.
     */
    public function deleteByHash(string $tokenHash): void;

    /**
     * Supprime tous les tokens associés à un utilisateur.
     *
     * Cette opération peut notamment être utilisée lors d'une
     * déconnexion globale ou de la révocation des connexions persistantes.
     *
     * @param int $userId Identifiant de l'utilisateur concerné.
     */
    public function deleteByUser(int $userId): void;
}