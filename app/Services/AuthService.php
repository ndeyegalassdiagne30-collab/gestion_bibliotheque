<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\RememberTokenRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

/**
 * Service responsable de l'authentification des utilisateurs.
 *
 * Centralise la connexion, la déconnexion, la gestion de la session
 * et le mécanisme « Se souvenir de moi ».
 */
class AuthService
{
    /**
     * Nom du cookie utilisé pour maintenir la connexion de l'utilisateur.
     */
    public const COOKIE_NAME = 'remember_me';

    /**
     * Durée de validité du cookie de connexion persistante.
     *
     * Correspond à 30 jours exprimés en secondes.
     */
    public const COOKIE_DUREE = 30 * 24 * 3600;

    /**
     * Initialise le service d'authentification.
     *
     * @param UserRepositoryInterface         $users  Repository des utilisateurs.
     * @param RememberTokenRepositoryInterface $tokens Repository des tokens persistants.
     */
    public function __construct(
        private UserRepositoryInterface $users,
        private RememberTokenRepositoryInterface $tokens,
    ) {}

    /**
     * Vérifie les identifiants fournis et connecte l'utilisateur.
     *
     * Le mot de passe fourni est comparé avec son empreinte enregistrée
     * en base de données à l'aide de password_verify().
     *
     * Lorsque l'option « Se souvenir de moi » est activée, un token
     * de connexion persistante est également créé.
     *
     * @param string $email    Adresse e-mail de l'utilisateur.
     * @param string $password Mot de passe fourni.
     * @param bool   $remember Active ou non la connexion persistante.
     *
     * @return bool True si l'authentification réussit, sinon false.
     */
    public function attempt(
        string $email,
        string $password,
        bool $remember = false
    ): bool {
        // Recherche l'utilisateur correspondant à l'adresse e-mail.
        $user = $this->users->findByEmail($email);

        // Refuse la connexion si l'utilisateur n'existe pas
        // ou si le mot de passe fourni est incorrect.
        if (
            $user === null
            || !password_verify($password, $user->password)
        ) {
            return false;
        }

        // Enregistre les informations nécessaires dans la session.
        $this->setSession($user);

        // Crée un token persistant si l'utilisateur a demandé
        // à rester connecté.
        if ($remember) {
            $this->rememberUser($user->id);
        }

        return true;
    }

    /**
     * Crée un token de connexion persistante et le stocke dans un cookie.
     *
     * Le token original est conservé uniquement dans le cookie du navigateur.
     * Seule son empreinte SHA-256 est enregistrée en base de données.
     *
     * Ainsi, une personne ayant accès à la base de données ne peut pas
     * directement utiliser la valeur enregistrée pour se connecter.
     *
     * @param int $userId Identifiant de l'utilisateur concerné.
     */
    public function rememberUser(int $userId): void
    {
        // Supprime les éventuels anciens tokens de l'utilisateur.
        $this->tokens->deleteByUser($userId);

        // Génère un token aléatoire cryptographiquement sécurisé.
        $token = bin2hex(random_bytes(32));

        // Enregistre uniquement l'empreinte du token en base.
        $this->tokens->create(
            $userId,
            hash('sha256', $token),
            date(
                'Y-m-d H:i:s',
                time() + self::COOKIE_DUREE
            )
        );

        // Conserve le token original uniquement dans le cookie.
        $this->setRememberCookie(
            $token,
            time() + self::COOKIE_DUREE
        );
    }

    /**
     * Tente de reconnecter automatiquement un utilisateur
     * à partir du cookie de connexion persistante.
     *
     * @return bool True si une session valide a pu être restaurée.
     */
    public function loginFromRememberToken(): bool
    {
        // Une session existante ne nécessite pas de reconnexion.
        if (!empty($_SESSION['user'])) {
            return true;
        }

        // Récupère le token présent dans le cookie.
        $token = $_COOKIE[self::COOKIE_NAME] ?? '';

        // Aucun cookie disponible : aucune reconnexion possible.
        if ($token === '') {
            return false;
        }

        // Recherche l'utilisateur à partir de l'empreinte du token.
        $userId = $this->tokens->findUserIdByHash(
            hash('sha256', $token)
        );

        // Le token est absent, invalide ou expiré.
        if ($userId === null) {
            $this->forgetUser();

            return false;
        }

        // Vérifie que l'utilisateur associé au token existe toujours.
        $user = $this->users->findById($userId);

        if ($user === null) {
            $this->forgetUser();

            return false;
        }

        // Restaure la session de l'utilisateur.
        $this->setSession($user);

        return true;
    }

    /**
     * Déconnecte l'utilisateur actuellement connecté.
     *
     * Supprime le cookie de connexion persistante, invalide les tokens
     * associés et supprime les informations de session.
     */
    public function logout(): void
    {
        // Récupère l'identifiant avant de supprimer la session.
        $userId = $_SESSION['user']['id'] ?? null;

        // Supprime le cookie et invalide le token courant.
        $this->forgetUser();

        // Supprime les éventuels tokens persistants de l'utilisateur.
        if ($userId !== null) {
            $this->tokens->deleteByUser($userId);
        }

        // Supprime les informations de l'utilisateur de la session.
        unset($_SESSION['user']);
    }

    /**
     * Supprime le cookie de connexion persistante et invalide
     * le token correspondant en base de données.
     */
    public function forgetUser(): void
    {
        // Récupère le token présent dans le cookie.
        $token = $_COOKIE[self::COOKIE_NAME] ?? '';

        // Invalide le token correspondant en base de données.
        if ($token !== '') {
            $this->tokens->deleteByHash(
                hash('sha256', $token)
            );
        }

        // Expire le cookie immédiatement.
        $this->setRememberCookie('', time() - 3600);
    }

    /**
     * Retourne les informations de l'utilisateur actuellement connecté.
     *
     * @return array{
     *     id:int,
     *     nom:string,
     *     prenom:string,
     *     email:string,
     *     role:string
     * }|null
     */
    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Vérifie si un utilisateur est actuellement connecté.
     *
     * @return bool True si une session utilisateur existe.
     */
    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Retourne le rôle de l'utilisateur connecté.
     *
     * @return string|null Rôle de l'utilisateur ou null si aucun utilisateur
     *                    n'est connecté.
     */
    public function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    /**
     * Retourne l'identifiant de l'utilisateur connecté.
     *
     * @return int|null Identifiant de l'utilisateur ou null si aucun
     *                 utilisateur n'est connecté.
     */
    public function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    /**
     * Initialise les informations utilisateur dans la session.
     *
     * Seules les informations nécessaires à l'application sont stockées
     * afin d'éviter de conserver inutilement des données sensibles.
     *
     * @param User $user Utilisateur à enregistrer dans la session.
     */
    private function setSession(User $user): void
    {
        $_SESSION['user'] = [
            'id'     => $user->id,
            'nom'    => $user->nom,
            'prenom' => $user->prenom,
            'email'  => $user->email,
            'role'   => $user->role,
        ];
    }

    /**
     * Configure le cookie de connexion persistante.
     *
     * Le cookie est protégé par les attributs HttpOnly et SameSite
     * afin de limiter certains risques liés à son utilisation.
     *
     * @param string $value   Valeur du cookie.
     * @param int    $expires Date d'expiration sous forme de timestamp Unix.
     */
    private function setRememberCookie(
        string $value,
        int $expires
    ): void {
        setcookie(self::COOKIE_NAME, $value, [
            'expires'  => $expires,
            'path'     => '/',
            'secure'   => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}