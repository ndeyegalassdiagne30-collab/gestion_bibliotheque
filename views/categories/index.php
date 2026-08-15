<?php
/** @var \App\Models\Category[] $categories */
$role = $_SESSION['user']['role'] ?? null;
?>
<div class="flex items-center justify-between gap-4 mb-6">
    <h1 class="page-title">Catégories</h1>
    <a href="<?= $base ?>/categories/create" class="btn btn-primary">Nouvelle catégorie</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($categories as $category): ?>
    <div class="card p-5 flex flex-col">
        <h2 class="text-base font-bold"><?= htmlspecialchars($category->libelle) ?></h2>
        <p class="text-sm muted mt-1 flex-1"><?= htmlspecialchars($category->description) ?></p>

        <div class="flex gap-1.5 mt-4">
            <a href="<?= $base ?>/categories/<?= $category->id ?>/edit" class="btn btn-ghost btn-sm">Modifier</a>

            <?php if ($role === 'Admin'): ?>
            <form method="post" action="<?= $base ?>/categories/<?= $category->id ?>/delete"
                  onsubmit="return confirm('Supprimer cette catégorie ?');">
                <input type="hidden" name="_token" value="<?= csrf() ?>">
                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($categories)): ?>
    <p class="text-center faint py-10">Aucune catégorie pour le moment.</p>
<?php endif; ?>
