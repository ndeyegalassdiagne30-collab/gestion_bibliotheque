<?php
/** @var \App\Models\Book $book */
/** @var \App\Models\Category[] $categories */
?>
<div class="max-w-2xl mx-auto">
    <h1 class="page-title mb-6">Modifier le livre</h1>

    <form method="post" action="<?= $base ?>/books/<?= $book->id ?>/update" enctype="multipart/form-data"
          class="card p-6 space-y-5">
        <input type="hidden" name="_token" value="<?= csrf() ?>">

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="isbn" class="label">ISBN</label>
                <input type="text" id="isbn" name="isbn" required value="<?= htmlspecialchars($book->isbn) ?>"
                       class="input">
            </div>
            <div>
                <label for="categorie_id" class="label">Catégorie</label>
                <select id="categorie_id" name="categorie_id" class="input">
                    <option value="">Aucune</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->id ?>"
                            <?= $book->categorieId === $category->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category->libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="titre" class="label">Titre</label>
            <input type="text" id="titre" name="titre" required value="<?= htmlspecialchars($book->titre) ?>"
                   class="input">
        </div>

        <div>
            <label for="auteur" class="label">Auteur</label>
            <input type="text" id="auteur" name="auteur" required value="<?= htmlspecialchars($book->auteur) ?>"
                   class="input">
        </div>

        <div>
            <label for="description" class="label">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="input"><?= htmlspecialchars($book->description) ?></textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="date_publication" class="label">Date de publication</label>
                <input type="date" id="date_publication" name="date_publication"
                       value="<?= htmlspecialchars((string) $book->datePublication) ?>" class="input">
            </div>
            <div>
                <label for="quantite" class="label">Quantité</label>
                <input type="number" id="quantite" name="quantite" min="0" value="<?= $book->quantite ?>" required
                       class="input">
            </div>
        </div>

        <div>
            <label for="couverture" class="label">Couverture (image)</label>

            <?php if ($book->couverture): ?>
            <div class="mb-3 flex items-center gap-3 p-2 rounded-lg" style="background: var(--prune-100);">
                <img src="<?= image_url($book->couverture) ?>" alt="<?= htmlspecialchars($book->titre) ?>"
                     class="w-14 h-20 object-cover rounded-md">
                <span class="text-xs" style="color: var(--prune);">
                    Couverture actuelle, laissez vide pour la conserver.
                </span>
            </div>
            <?php endif; ?>

            <input type="file" id="couverture" name="couverture" accept="image/png,image/jpeg,image/gif,image/webp"
                   class="input">
            <p class="mt-1.5 text-xs faint">JPG, PNG, GIF ou WebP, 2 Mo maximum.</p>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="<?= $base ?>/books" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
