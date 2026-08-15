<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RememberTokenRepositoryInterface;
use PDO;

/**
 * Repository chargé de la gestion des tokens de connexion persistante.
 *
 * Permet de créer, vérifier et supprimer les tokens utilisés
 * pour la fonctionnalité « Se souvenir de moi ».
 */
class RememberTokenRepository implements RememberTokenRepositoryInterface
{
    /**
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Enregistre un token de connexion associé à un utilisateur.
     *
     * @param int    $userId    Identifiant de l'utilisateur.
     * @param string $tokenHash Empreinte du token.
     * @param string $expiresAt Date et heure d'expiration du token.
     */
    public function create(
        int $userId,
        string $tokenHash,
        string $expiresAt
    ): void {
        $this->pdo->prepare(
            'INSERT INTO remember_tokens (
                user_id,
                token_hash,
                expires_at
            )
            VALUES (?, ?, ?)'
        )->execute([
            $userId,
            $tokenHash,
            $expiresAt,
        ]);
    }

    /**
     * Recherche l'utilisateur associé à un token valide.
     *
     * Le token est considéré comme valide uniquement si sa date
     * d'expiration est postérieure à la date et l'heure actuelles.
     *
     * @param string $tokenHash Empreinte du token à vérifier.
     *
     * @return int|null Identifiant de l'utilisateur ou null si le token
     *                  est inexistant ou expiré.
     */
    public function findUserIdByHash(string $tokenHash): ?int
    {
        $stmt = $this->pdo->prepare(
            'SELECT user_id
             FROM remember_tokens
             WHERE token_hash = ?
             AND expires_at > NOW()'
        );

        $stmt->execute([$tokenHash]);

        $userId = $stmt->fetchColumn();

        return $userId === false
            ? null
            : (int) $userId;
    }

    /**
     * Supprime un token à partir de son empreinte.
     *
     * @param string $tokenHash Empreinte du token.
     */
    public function deleteByHash(string $tokenHash): void
    {
        $this->pdo
            ->prepare(
                'DELETE FROM remember_tokens
                 WHERE token_hash = ?'
            )
            ->execute([$tokenHash]);
    }

    /**
     * Supprime tous les tokens associés à un utilisateur.
     *
     * Cette opération permet notamment d'invalider toutes ses
     * connexions persistantes.
     *
     * @param int $userId Identifiant de l'utilisateur.
     */
    public function deleteByUser(int $userId): void
    {
        $this->pdo
            ->prepare(
                'DELETE FROM remember_tokens
                 WHERE user_id = ?'
            )
            ->execute([$userId]);
    }
}