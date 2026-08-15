<?php
/** @var array $stats */
$user = $_SESSION['user'];

$indicateurs = [
    ['Total livres',       (int) $stats['total_livres']],
    ['Livres disponibles', (int) $stats['livres_disponibles']],
    ['Utilisateurs',       (int) $stats['total_utilisateurs']],
    ['Emprunts en cours',  (int) $stats['emprunts_en_cours']],
    ['Emprunts retournés', (int) $stats['emprunts_retournes']],
];
?>
<div class="mb-6">
    <h1 class="page-title">Tableau de bord</h1>
    <p class="muted">Bienvenue, <?= htmlspecialchars($user['prenom']) ?> !</p>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <?php foreach ($indicateurs as [$libelle, $valeur]): ?>
    <div class="card p-4">
        <p class="text-xs font-semibold muted"><?= $libelle ?></p>
        <p class="text-3xl font-bold mt-1" style="color: var(--prune);"><?= $valeur ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <div class="card p-6">
        <h2 class="text-base font-bold mb-4">Livres les plus empruntés</h2>
        <ol class="space-y-2">
            <?php foreach ($stats['livres_plus_empruntes'] as $book): ?>
                <li class="flex items-center justify-between gap-4 py-2 px-3 rounded-lg"
                    style="background: #FBFAFC;">
                    <div class="min-w-0">
                        <a href="<?= $base ?>/books/<?= $book->id ?>" class="link block truncate">
                            <?= htmlspecialchars($book->titre) ?>
                        </a>
                        <p class="text-xs faint truncate"><?= htmlspecialchars($book->auteur) ?></p>
                    </div>
                    <span class="badge badge-brand shrink-0">
                        <?= (int) $book->totalEmprunts ?> emprunt(s)
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>

        <?php if (empty($stats['livres_plus_empruntes'])): ?>
            <p class="faint text-sm">Aucun emprunt enregistré.</p>
        <?php endif; ?>
    </div>

    <div class="card p-6">
        <h2 class="text-base font-bold mb-4">Lecteurs les plus actifs</h2>
        <ol class="space-y-2">
            <?php foreach ($stats['lecteurs_plus_actifs'] as $reader): ?>
                <li class="flex items-center justify-between gap-4 py-2 px-3 rounded-lg"
                    style="background: #FBFAFC;">
                    <span class="font-medium truncate"><?= htmlspecialchars($reader->nomComplet()) ?></span>
                    <span class="badge badge-brand shrink-0">
                        <?= (int) $reader->totalEmprunts ?> emprunt(s)
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>

        <?php if (empty($stats['lecteurs_plus_actifs'])): ?>
            <p class="faint text-sm">Aucun lecteur enregistré.</p>
        <?php endif; ?>
    </div>
</div>
