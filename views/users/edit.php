<?php
/** @var \App\Models\User $user */
/** @var array{id:int,libelle:string}[] $roles */
?>
<div class="max-w-lg mx-auto">
    <h1 class="page-title mb-6">Modifier l'utilisateur</h1>

    <form method="post" action="<?= $base ?>/users/<?= $user->id ?>/update" class="card p-6 space-y-5">
        <input type="hidden" name="_token" value="<?= csrf() ?>">

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="nom" class="label">Nom</label>
                <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($user->nom) ?>"
                       class="input">
            </div>
            <div>
                <label for="prenom" class="label">Prénom</label>
                <input type="text" id="prenom" name="prenom" required value="<?= htmlspecialchars($user->prenom) ?>"
                       class="input">
            </div>
        </div>

        <div>
            <label for="email" class="label">Adresse e-mail</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($user->email) ?>"
                   class="input">
        </div>

        <div>
            <label for="telephone" class="label">Téléphone</label>
            <input type="text" id="telephone" name="telephone"
                   value="<?= htmlspecialchars((string) $user->telephone) ?>" class="input">
        </div>

        <div>
            <label for="password" class="label">
                Nouveau mot de passe
                <span class="faint font-normal">(laisser vide pour ne pas changer)</span>
            </label>
            <input type="password" id="password" name="password" class="input">
        </div>

        <div>
            <label for="role_id" class="label">Rôle</label>
            <select id="role_id" name="role_id" required class="input">
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>" <?= $user->roleId === (int) $role['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="<?= $base ?>/users" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
