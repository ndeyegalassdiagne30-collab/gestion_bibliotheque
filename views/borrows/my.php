<?php
/** @var \App\Models\Borrow[] $borrows */
$userId = (int) ($_SESSION['user']['id'] ?? 0);
$role = $_SESSION['user']['role'] ?? null;
$canReturn = in_array($role, ['Admin', 'Bibliothecaire'], true);
?>
<h1 class="page-title mb-6">Mes emprunts</h1>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
    <table class="table">
        <thead>
            <tr>
                <th>Livre</th>
                <th>Date d'emprunt</th>
                <th>Retour prévu</th>
                <th>Retour effectué</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrows as $borrow): ?>
            <tr>
                <td class="font-medium"><?= htmlspecialchars((string) $borrow->bookTitre) ?></td>
                <td class="muted"><?= htmlspecialchars($borrow->dateEmprunt) ?></td>
                <td>
                    <?php if ($borrow->estEnRetard()): ?>
                        <span class="badge badge-bad">
                            <?= htmlspecialchars($borrow->dateRetourPrevue) ?> · en retard
                        </span>
                    <?php else: ?>
                        <span class="muted"><?= htmlspecialchars($borrow->dateRetourPrevue) ?></span>
                    <?php endif; ?>
                </td>
                <td class="muted"><?= htmlspecialchars((string) $borrow->dateRetour) ?></td>
                <td>
                    <span class="badge <?= $borrow->estEnCours() ? 'badge-warn' : 'badge-ok' ?>">
                        <?= $borrow->estEnCours() ? 'En cours' : 'Retourné' ?>
                    </span>
                </td>
                <td>
                    <?php if ($borrow->estEnCours() && ($canReturn || $borrow->userId === $userId)): ?>
                    <form method="post" action="<?= $base ?>/borrows/<?= $borrow->id ?>/return">
                        <input type="hidden" name="_token" value="<?= csrf() ?>">
                        <button type="submit" class="btn btn-secondary btn-sm">Retourner</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php if (empty($borrows)): ?>
        <p class="p-6 text-center faint">Vous n'avez pas encore d'emprunt.</p>
    <?php endif; ?>
</div>
