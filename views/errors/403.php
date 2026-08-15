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
    <title>Accès refusé · Bibliothèque du Savoir</title>
    <?php include VIEW_PATH . '/errors/_style.php'; ?>
</head>
<body>
    <div class="box">
        <p class="code">403</p>
        <h1>Accès refusé</h1>
        <p class="lead">Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
        <a href="<?= $base ?>/" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html>
