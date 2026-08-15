<div class="max-w-lg mx-auto">
    <h1 class="page-title mb-6">Nouvelle catégorie</h1>

    <form method="post" action="<?= $base ?>/categories" class="card p-6 space-y-5">
        <input type="hidden" name="_token" value="<?= csrf() ?>">

        <div>
            <label for="libelle" class="label">Libellé</label>
            <input type="text" id="libelle" name="libelle" required class="input">
        </div>

        <div>
            <label for="description" class="label">Description</label>
            <textarea id="description" name="description" rows="4" class="input"></textarea>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="<?= $base ?>/categories" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer la catégorie</button>
        </div>
    </form>
</div>
