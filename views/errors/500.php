<?php
/**
 * Cette page est rendue sans gabarit : elle embarque donc son propre style.
 *
 * @var string $message
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur serveur · Bibliothèque du Savoir</title>
    <?php include VIEW_PATH . '/errors/_style.php'; ?>
</head>
<body>
    <div class="box">
        <p class="code">500</p>
        <h1>Erreur interne du serveur</h1>
        <p class="lead">Une erreur inattendue est survenue.</p>
        <pre class="detail"><?= htmlspecialchars($message) ?></pre>
        <a href="<?= $base ?>/" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html>
