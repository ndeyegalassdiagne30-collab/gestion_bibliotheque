<?php
/** @var \App\Models\Book[] $books */
/** @var \App\Models\Category[] $categories */
/** @var string $term */
/** @var mixed $categoryId */
/** @var string $filter */
$role = $_SESSION['user']['role'] ?? null;
$canManage = in_array($role, ['Admin', 'Bibliothecaire'], true);
?>
<div class="flex items-center justify-between gap-4 mb-6">
    <h1 class="page-title">Catalogue des livres</h1>
    <?php if ($canManage): ?>
    <a href="<?= $base ?>/books/create" class="btn btn-primary">Nouveau livre</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= $base ?>/books" class="card p-4 mb-6 grid sm:grid-cols-4 gap-3">
    <input type="text" id="q" name="q" value="<?= htmlspecialchars($term) ?>" placeholder="Titre, auteur, ISBN…"
           aria-label="Rechercher un livre" class="input">

    <select id="categorie" name="categorie" aria-label="Filtrer par catégorie" class="input">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category->id ?>" <?= (string) $categoryId === (string) $category->id ? 'selected' : '' ?>>
                <?= htmlspecialchars($category->libelle) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select id="dispo" name="dispo" aria-label="Filtrer par disponibilité" class="input">
        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Tous les livres</option>
        <option value="disponible" <?= $filter === 'disponible' ? 'selected' : '' ?>>Disponibles</option>
        <option value="indisponible" <?= $filter === 'indisponible' ? 'selected' : '' ?>>Indisponibles</option>
    </select>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
    <table class="table">
        <thead>
            <tr>
                <th>Couverture</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Catégorie</th>
                <th>Quantité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td>
                    <?php if ($book->couverture): ?>
                    <img src="<?= image_url($book->couverture) ?>" alt="<?= htmlspecialchars($book->titre) ?>"
                         class="w-9 h-12 object-cover rounded-md">
                    <?php else: ?>
                    <span class="inline-block w-9 h-12 rounded-md" style="background: var(--prune-100);"></span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= $base ?>/books/<?= $book->id ?>" class="link">
                        <?= htmlspecialchars($book->titre) ?>
                    </a>
                </td>
                <td class="muted"><?= htmlspecialchars($book->auteur) ?></td>
                <td class="muted"><?= htmlspecialchars((string) $book->categorieLibelle) ?></td>
                <td class="muted"><?= $book->quantite ?></td>
                <td>
                    <span class="badge <?= $book->disponible() ? 'badge-ok' : 'badge-bad' ?>">
                        <?= $book->statut() ?>
                    </span>
                </td>
                <td>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a href="<?= $base ?>/books/<?= $book->id ?>" class="btn btn-ghost btn-sm">Voir</a>

                        <?php if ($book->disponible()): ?>
                        <form method="post" action="<?= $base ?>/books/<?= $book->id ?>/borrow">
                            <input type="hidden" name="_token" value="<?= csrf() ?>">
                            <button type="submit" class="btn btn-secondary btn-sm">Emprunter</button>
                        </form>
                        <?php endif; ?>

                        <?php if ($canManage): ?>
                            <a href="<?= $base ?>/books/<?= $book->id ?>/edit" class="btn btn-ghost btn-sm">Modifier</a>
                            <form method="post" action="<?= $base ?>/books/<?= $book->id ?>/delete"
                                  onsubmit="return confirm('Supprimer ce livre ?');">
                                <input type="hidden" name="_token" value="<?= csrf() ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php if (empty($books)): ?>
        <p class="p-6 text-center faint">Aucun livre ne correspond à vos critères.</p>
    <?php endif; ?>
</div>
