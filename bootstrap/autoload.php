<?php

declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';

/**
 * Enregistre un autoloader PSR-4 simplifié pour les namespaces de l'application.
 *
 * Les namespaces sont associés à leurs répertoires respectifs afin de permettre
 * le chargement automatique des classes sans avoir à utiliser des require
 * explicites dans chaque fichier.
 */
spl_autoload_register(function (string $classe): void {
    $prefixes = [
        'App\\'        => __DIR__ . '/../app/',
        'Core\\'       => __DIR__ . '/../Core/',
        'Exceptions\\' => __DIR__ . '/../Exceptions/',
    ];

    foreach ($prefixes as $prefixe => $base) {
        if (str_starts_with($classe, $prefixe)) {
            $chemin = $base
                . str_replace('\\', '/', substr($classe, strlen($prefixe)))
                . '.php';

            if (file_exists($chemin)) {
                require $chemin;
                return;
            }
        }
    }
});


/**
 * Définit le chemin absolu vers le répertoire contenant les vues.
 *
 * La constante VIEW_PATH peut être utilisée par les composants responsables
 * du rendu afin de localiser les fichiers de templates de l'application.
 */
if (!defined('VIEW_PATH')) {
    define('VIEW_PATH', __DIR__ . '/../views');
}


/**
 * Enregistre un message flash dans la session utilisateur.
 *
 * Les messages flash sont généralement utilisés pour transmettre une
 * information temporaire à l'utilisateur après une action, par exemple
 * après la création, modification ou suppression d'une ressource.
 *
 * @param string $type    Type du message (success, error, warning, etc.).
 * @param string $message Contenu du message à afficher.
 *
 * @return void
 */
if (!function_exists('flash')) {
    function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}


/**
 * Génère et retourne le token CSRF associé à la session courante.
 *
 * Si aucun token n'existe encore, une valeur aléatoire cryptographiquement
 * sécurisée est générée puis stockée dans la session.
 *
 * Le même token est ensuite réutilisé pendant toute la durée de la session.
 * Il peut notamment être intégré aux formulaires afin de vérifier
 * l'authenticité des requêtes sensibles.
 *
 * @return string Token CSRF de la session courante.
 */
if (!function_exists('csrf')) {
    function csrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }
}


/**
 * Convertit un chemin d'image en URL exploitable par le navigateur.
 *
 * Les chemins relatifs correspondant aux fichiers stockés localement sont
 * préfixés par l'URL de base de l'application.
 *
 * Les URLs absolues, notamment celles fournies par un service externe comme
 * Cloudinary, sont retournées sans modification.
 *
 * @param string|null $path Chemin relatif ou URL absolue de l'image.
 *
 * @return string URL complète de l'image, ou une chaîne vide si aucun chemin
 *                n'est fourni.
 */
if (!function_exists('image_url')) {
    function image_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return \Core\View::baseUrl() . '/' . ltrim($path, '/');
    }
}


if (is_file($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');

        $key = trim($key);
        $value = trim($value);

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

/**
 * Retourne la valeur d'une variable d'environnement.
 *
 * Les variables proviennent du fichier .env chargé ci-dessus, ou de
 * l'environnement du serveur lorsque l'application est déployée.
 *
 * @param string $key     Nom de la variable recherchée.
 * @param mixed  $default Valeur retournée si la variable est absente.
 *
 * @return mixed Valeur de la variable ou valeur par défaut.
 */
if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}
