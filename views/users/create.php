<?php /** @var array{id:int,libelle:string}[] $roles */ ?>
<div class="max-w-lg mx-auto">
    <h1 class="page-title mb-6">Nouvel utilisateur</h1>

    <form method="post" action="<?= $base ?>/users" class="card p-6 space-y-5">
        <input type="hidden" name="_token" value="<?= csrf() ?>">

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="nom" class="label">Nom</label>
                <input type="text" id="nom" name="nom" required class="input">
            </div>
            <div>
                <label for="prenom" class="label">Prénom</label>
                <input type="text" id="prenom" name="prenom" required class="input">
            </div>
        </div>

        <div>
            <label for="email" class="label">Adresse e-mail</label>
            <input type="email" id="email" name="email" required class="input">
        </div>

        <div>
            <label for="telephone" class="label">Téléphone</label>
            <input type="text" id="telephone" name="telephone" class="input">
        </div>

        <div>
            <label for="password" class="label">Mot de passe</label>
            <input type="password" id="password" name="password" required class="input">
        </div>

        <div>
            <label for="role_id" class="label">Rôle</label>
            <select id="role_id" name="role_id" required class="input">
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="<?= $base ?>/users" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
        </div>
    </form>
</div>
