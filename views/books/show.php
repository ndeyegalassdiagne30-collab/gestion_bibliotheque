<?php /** @var \App\Models\Book $book */ ?>
<div class="max-w-3xl">
    <a href="<?= $base ?>/books" class="btn btn-ghost btn-sm mb-4">&larr; Retour au catalogue</a>

    <div class="card p-6">
        <div class="flex flex-col sm:flex-row items-start gap-6">
            <?php if ($book->couverture): ?>
            <img src="<?= image_url($book->couverture) ?>" alt="<?= htmlspecialchars($book->titre) ?>"
                 class="w-36 h-52 object-cover rounded-xl shrink-0 border" style="border-color: var(--border);">
            <?php endif; ?>

            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="page-title"><?= htmlspecialchars($book->titre) ?></h1>
                        <p class="muted"><?= htmlspecialchars($book->auteur) ?></p>
                    </div>
                    <span class="badge shrink-0 <?= $book->disponible() ? 'badge-ok' : 'badge-bad' ?>">
                        <?= $book->statut() ?>
                    </span>
                </div>

                <dl class="mt-6 grid sm:grid-cols-2 gap-3 text-sm">
                    <div class="rounded-lg px-4 py-3" style="background: #FBFAFC;">
                        <dt class="text-xs uppercase faint font-semibold">ISBN</dt>
                        <dd class="font-medium mt-0.5"><?= htmlspecialchars($book->isbn) ?></dd>
                    </div>
                    <div class="rounded-lg px-4 py-3" style="background: #FBFAFC;">
                        <dt class="text-xs uppercase faint font-semibold">Catégorie</dt>
                        <dd class="font-medium mt-0.5"><?= htmlspecialchars((string) $book->categorieLibelle) ?></dd>
                    </div>
                    <div class="rounded-lg px-4 py-3" style="background: #FBFAFC;">
                        <dt class="text-xs uppercase faint font-semibold">Date de publication</dt>
                        <dd class="font-medium mt-0.5"><?= htmlspecialchars((string) $book->datePublication) ?></dd>
                    </div>
                    <div class="rounded-lg px-4 py-3" style="background: #FBFAFC;">
                        <dt class="text-xs uppercase faint font-semibold">Exemplaires disponibles</dt>
                        <dd class="font-medium mt-0.5"><?= $book->quantite ?></dd>
                    </div>
                </dl>

                <?php if ($book->description !== ''): ?>
                <div class="mt-6">
                    <h2 class="text-xs font-bold uppercase faint mb-2">Description</h2>
                    <p class="leading-relaxed"><?= nl2br(htmlspecialchars($book->description)) ?></p>
                </div>
                <?php endif; ?>

                <?php if ($book->disponible()): ?>
                <div class="mt-8">
                    <form method="post" action="<?= $base ?>/books/<?= $book->id ?>/borrow">
                        <input type="hidden" name="_token" value="<?= csrf() ?>">
                        <button type="submit" class="btn btn-primary">Emprunter ce livre</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
