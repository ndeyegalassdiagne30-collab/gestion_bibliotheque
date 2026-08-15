<?php

declare(strict_types=1);

namespace App\Services;

use Exceptions\ValidationException;

/**
 * Service responsable de la gestion des images envoyées par les utilisateurs.
 *
 * Le service prend en charge deux modes de stockage :
 * - stockage local dans le répertoire public/uploads ;
 * - stockage distant sur Cloudinary lorsque le service est configuré.
 *
 * Il assure également la validation du fichier avant son enregistrement.
 */
class UploadService
{
    /**
     * Taille maximale autorisée pour une image : 2 Mo.
     */
    private const MAX_SIZE = 2 * 1024 * 1024;

    /**
     * Liste des formats d'image autorisés et leurs types MIME correspondants.
     */
    private const TYPES = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
    ];

    private array $cloudinary;
    private string $uploadDir;

    /**
     * Charge la configuration Cloudinary et définit
     * le répertoire utilisé pour le stockage local.
     */
    public function __construct()
    {
        $this->cloudinary = require dirname(__DIR__, 2) . '/config/cloudinary.php';
        $this->uploadDir = dirname(__DIR__, 2) . '/public/uploads';
    }

    /**
     * Vérifie si Cloudinary dispose de toutes les informations
     * nécessaires pour effectuer un envoi distant.
     */
    public function isCloudinaryConfigured(): bool
    {
        return !empty($this->cloudinary['enabled'])
            && $this->cloudinary['cloud_name'] !== ''
            && $this->cloudinary['api_key'] !== ''
            && $this->cloudinary['api_secret'] !== '';
    }

    /**
     * Traite une image reçue depuis un formulaire.
     *
     * Après validation, l'image est envoyée vers Cloudinary
     * si celui-ci est configuré. Dans le cas contraire, elle
     * est enregistrée dans le stockage local.
     *
     * @param array<string, mixed> $file Élément provenant de $_FILES.
     * @return string|null URL ou chemin de l'image enregistrée,
     *                    ou null lorsqu'aucun fichier n'a été envoyé.
     *
     * @throws ValidationException Si le fichier est invalide ou
     *                             si son enregistrement échoue.
     */
    public function upload(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $this->validate($file);

        return $this->isCloudinaryConfigured()
            ? $this->uploadToCloudinary((string) $file['tmp_name'])
            : $this->uploadLocally((string) $file['tmp_name']);
    }

    /**
     * Vérifie que le fichier reçu respecte les règles de sécurité
     * et les contraintes définies par l'application.
     *
     * Les contrôles portent notamment sur :
     * - l'état de l'envoi ;
     * - la taille maximale ;
     * - le type MIME réel du fichier.
     *
     * @param array<string, mixed> $file Élément provenant de $_FILES.
     *
     * @throws ValidationException Si le fichier ne respecte pas
     *                             les contraintes définies.
     */
    private function validate(array $file): void
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new ValidationException("L'envoi de l'image a échoué.");
        }

        if ((int) $file['size'] > self::MAX_SIZE) {
            throw new ValidationException("L'image est trop volumineuse (2 Mo maximum).");
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo === false
            ? ''
            : finfo_file($finfo, (string) $file['tmp_name']);

        if ($finfo !== false) {
            finfo_close($finfo);
        }

        if (!in_array($mime, self::TYPES, true)) {
            throw new ValidationException(
                'Le fichier doit être une image (JPG, PNG, GIF ou WebP).'
            );
        }
    }

    /**
     * Enregistre l'image dans le stockage local de l'application.
     *
     * Un nom de fichier aléatoire est généré afin d'éviter
     * les collisions et de ne pas conserver le nom original
     * fourni par l'utilisateur.
     *
     * @param string $tmpName Chemin temporaire du fichier envoyé.
     * @return string Chemin public permettant d'accéder à l'image.
     *
     * @throws ValidationException Si l'enregistrement échoue.
     */
    private function uploadLocally(string $tmpName): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo === false
            ? ''
            : finfo_file($finfo, $tmpName);

        if ($finfo !== false) {
            finfo_close($finfo);
        }

        $extension = array_search($mime, self::TYPES, true);
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0775, true);
        }

        if (!move_uploaded_file($tmpName, $this->uploadDir . '/' . $filename)) {
            throw new ValidationException(
                "Impossible d'enregistrer l'image sur le serveur."
            );
        }

        return '/uploads/' . $filename;
    }

    /**
     * Envoie l'image vers Cloudinary via son API REST.
     *
     * Une signature SHA-1 est générée à partir de l'horodatage
     * et du secret Cloudinary afin d'authentifier la requête.
     *
     * @param string $tmpName Chemin temporaire du fichier à envoyer.
     * @return string URL sécurisée de l'image hébergée sur Cloudinary.
     *
     * @throws ValidationException Si la communication avec Cloudinary
     *                             échoue ou si l'image est refusée.
     */
    private function uploadToCloudinary(string $tmpName): string
    {
        $timestamp = time();
        $signature = sha1(
            'timestamp=' . $timestamp . $this->cloudinary['api_secret']
        );

        $ch = curl_init(
            'https://api.cloudinary.com/v1_1/'
            . $this->cloudinary['cloud_name']
            . '/image/upload'
        );

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => [
                'file'      => new \CURLFile($tmpName),
                'api_key'   => (string) $this->cloudinary['api_key'],
                'timestamp' => (string) $timestamp,
                'signature' => $signature,
            ],
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error !== '' || !is_string($response)) {
            throw new ValidationException(
                'Échec de la communication avec Cloudinary.'
            );
        }

        $data = json_decode($response, true);

        if (!is_array($data) || empty($data['secure_url'])) {
            throw new ValidationException(
                "Cloudinary a refusé l'image."
            );
        }

        return (string) $data['secure_url'];
    }
}