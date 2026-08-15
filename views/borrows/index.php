<?php /** @var \App\Models\Borrow[] $borrows */ ?>
<h1 class="page-title mb-6">Emprunts en cours</h1>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
    <table class="table">
        <thead>
            <tr>
                <th>Lecteur</th>
                <th>Livre</th>
                <th>Date d'emprunt</th>
                <th>Retour prévu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrows as $borrow): ?>
            <tr>
                <td class="font-medium">
                    <?= htmlspecialchars(($borrow->userPrenom ?? '') . ' ' . ($borrow->userNom ?? '')) ?>
                </td>
                <td class="muted"><?= htmlspecialchars((string) $borrow->bookTitre) ?></td>
                <td class="muted"><?= htmlspecialchars($borrow->dateEmprunt) ?></td>
                <td>
                    <?php if ($borrow->estEnRetard()): ?>
                        <span class="badge badge-bad">
                            En retard · <?= htmlspecialchars($borrow->dateRetourPrevue) ?>
                        </span>
                    <?php else: ?>
                        <span class="muted"><?= htmlspecialchars($borrow->dateRetourPrevue) ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="post" action="<?= $base ?>/borrows/<?= $borrow->id ?>/return">
                        <input type="hidden" name="_token" value="<?= csrf() ?>">
                        <button type="submit" class="btn btn-secondary btn-sm">Marquer comme retourné</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php if (empty($borrows)): ?>
        <p class="p-6 text-center faint">Aucun emprunt en cours.</p>
    <?php endif; ?>
</div>
