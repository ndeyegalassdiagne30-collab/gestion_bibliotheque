<?php

declare(strict_types=1);

/**
 * Configuration Cloudinary (upload des couvertures de livres).
 *
 * Si le service est activé et que les identifiants sont renseignés, les images
 * sont envoyées vers Cloudinary (API REST via cURL) et l'URL distante est
 * enregistrée en base.
 *
 * Sans identifiants (par défaut), les images sont simplement enregistrées
 * localement dans `public/uploads/` : l'application fonctionne sans compte.
 *
 * Pour obtenir vos identifiants : https://cloudinary.com/ (compte gratuit),
 * puis rubrique « Dashboard » du compte.
 */

return [

    'enabled' => filter_var(
        env('CLOUDINARY_ENABLED', true),
        FILTER_VALIDATE_BOOL
    ),

    // Les valeurs par défaut sont des chaînes vides, et non null : c'est ce
    // que UploadService compare pour savoir si Cloudinary est réellement
    // configuré. Sans cela, l'application tenterait un envoi distant avec
    // des identifiants vides au lieu d'enregistrer l'image localement.
    'cloud_name' => (string) env('CLOUDINARY_CLOUD_NAME', ''),
    'api_key'    => (string) env('CLOUDINARY_API_KEY', ''),
    'api_secret' => (string) env('CLOUDINARY_API_SECRET', ''),

];
