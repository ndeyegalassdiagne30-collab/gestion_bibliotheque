<?php
/**
 * Cette page est rendue sans gabarit : elle embarque donc son propre style.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable · Bibliothèque du Savoir</title>
    <?php include VIEW_PATH . '/errors/_style.php'; ?>
</head>
<body>
    <div class="box">
        <p class="code">404</p>
        <h1>Page introuvable</h1>
        <p class="lead">La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <a href="<?= $base ?>/" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html>
