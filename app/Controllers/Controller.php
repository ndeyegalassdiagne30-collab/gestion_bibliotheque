<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * Classe de base des contrôleurs de l'application.
 *
 * Centralise les fonctionnalités communes utilisées par les contrôleurs,
 * notamment l'accès aux données transmises par les requêtes HTTP.
 */
abstract class Controller
{
    /**
     * Récupère l'ensemble des données envoyées via une requête POST.
     *
     * Cette méthode permet aux contrôleurs enfants d'accéder aux données
     * du formulaire sans manipuler directement la variable superglobale
     * $_POST.
     *
     * @return array<string, mixed> Données reçues dans la requête POST.
     */
    protected function input(): array
    {
        return $_POST;
    }

    /**
     * Récupère une valeur provenant de la requête HTTP.
     *
     * La méthode recherche d'abord la valeur dans $_POST, puis dans $_GET.
     * Si la clé n'existe dans aucune des deux sources, la valeur par défaut
     * est retournée.
     *
     * @param string $key     Nom de la donnée recherchée.
     * @param mixed  $default Valeur retournée si la donnée est absente.
     *
     * @return mixed Valeur récupérée ou valeur par défaut.
     */
    protected function value(
        string $key,
        mixed $default = null
    ): mixed {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}