<?php
/** @var \App\Models\User[] $users */
/** @var string $term */
?>
<div class="flex items-center justify-between gap-4 mb-6">
    <h1 class="page-title">Utilisateurs</h1>
    <a href="<?= $base ?>/users/create" class="btn btn-primary">Nouvel utilisateur</a>
</div>

<form method="get" action="<?= $base ?>/users" class="card p-4 mb-6 flex gap-3">
    <input type="text" id="q" name="q" value="<?= htmlspecialchars($term) ?>"
           placeholder="Rechercher (nom, prénom, e-mail)…"
           aria-label="Rechercher un utilisateur" class="input flex-1">
    <button type="submit" class="btn btn-secondary">Rechercher</button>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Téléphone</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td class="font-medium"><?= htmlspecialchars($user->nomComplet()) ?></td>
                <td class="muted"><?= htmlspecialchars($user->email) ?></td>
                <td class="muted"><?= htmlspecialchars((string) $user->telephone) ?></td>
                <td>
                    <span class="badge <?= $user->role === 'Admin' ? 'badge-brand' : 'badge-mute' ?>">
                        <?= htmlspecialchars($user->role) ?>
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-1.5">
                        <a href="<?= $base ?>/users/<?= $user->id ?>/edit" class="btn btn-ghost btn-sm">Modifier</a>
                        <form method="post" action="<?= $base ?>/users/<?= $user->id ?>/delete"
                              onsubmit="return confirm('Supprimer cet utilisateur ?');">
                            <input type="hidden" name="_token" value="<?= csrf() ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php if (empty($users)): ?>
        <p class="p-6 text-center faint">Aucun utilisateur trouvé.</p>
    <?php endif; ?>
</div>
