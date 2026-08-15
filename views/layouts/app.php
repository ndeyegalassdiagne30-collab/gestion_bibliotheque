<?php
/** @var string $content */
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Chemin courant, utilisé pour mettre en évidence l'onglet actif de la
// navigation. On retire le préfixe du sous-dossier comme le fait le routeur.
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($base !== '' && str_starts_with($chemin, $base)) {
    $chemin = substr($chemin, strlen($base));
}

$chemin = $chemin === '' ? '/' : $chemin;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars((string) $title) . ' · ' : '' ?>Bibliothèque du Savoir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            /* Couleurs de marque. Le prune est rare : réservé aux actions
               primaires, aux accents et aux badges de marque. Jamais un
               aplat pleine page, jamais un statut. */
            --prune: #5C1F57;
            --prune-hover: #4A1946;
            --prune-100: #EFE4EE;

            /* Neutres */
            --page: #F7F6F8;
            --surface: #FFFFFF;
            --border: #E7E3E9;
            --border-strong: #D8D2DB;
            --text: #2A222B;
            --muted: #6B6270;
            --faint: #9C94A1;

            /* Statuts : toujours le trio vert / ambre / rouge. */
            --ok: #15803D;
            --ok-bg: #E7F6EC;
            --warn: #B45309;
            --warn-bg: #FDF3E3;
            --bad: #B91C1C;
            --bad-bg: #FCECEC;
        }

        body {
            background: var(--page);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        /* --- Surfaces --- */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(42, 34, 43, .04);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .muted { color: var(--muted); }
        .faint { color: var(--faint); }

        /* --- Boutons --- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .625rem 1.125rem;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: .875rem;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .btn-primary {
            background: var(--prune);
            color: #FFFFFF;
        }
        .btn-primary:hover { background: var(--prune-hover); }
        .btn-primary:active { background: var(--prune-hover); }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--border-strong);
            color: var(--text);
        }
        .btn-secondary:hover {
            background: var(--prune-100);
            border-color: var(--prune);
            color: var(--prune);
        }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
        }
        .btn-ghost:hover { background: var(--prune-100); color: var(--prune); }

        .btn-danger {
            background: transparent;
            color: var(--bad);
        }
        .btn-danger:hover { background: var(--bad-bg); }

        .btn-sm {
            padding: .35rem .7rem;
            font-size: .75rem;
            border-radius: 8px;
        }

        .btn:focus-visible {
            outline: 2px solid var(--prune);
            outline-offset: 2px;
        }

        /* --- Formulaires --- */
        .label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: .375rem;
        }

        .input {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            padding: .625rem .875rem;
            font-size: .875rem;
            color: var(--text);
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .input::placeholder { color: var(--faint); }
        .input:focus {
            outline: none;
            border-color: var(--prune);
            box-shadow: 0 0 0 3px var(--prune-100);
        }

        .input[type="file"] { padding: .45rem .5rem; }
        .input[type="file"]::file-selector-button {
            margin-right: .75rem;
            padding: .35rem .75rem;
            border: 0;
            border-radius: 8px;
            background: var(--prune-100);
            color: var(--prune);
            font-weight: 600;
            font-size: .8125rem;
            cursor: pointer;
        }

        .check {
            width: 1rem;
            height: 1rem;
            accent-color: var(--prune);
        }

        /* --- Badges --- */
        .badge {
            display: inline-block;
            padding: .25rem .625rem;
            border-radius: 999px;
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .02em;
        }
        .badge-brand { background: var(--prune-100); color: var(--prune); }
        .badge-ok    { background: var(--ok-bg);    color: var(--ok); }
        .badge-warn  { background: var(--warn-bg);  color: var(--warn); }
        .badge-bad   { background: var(--bad-bg);   color: var(--bad); }
        .badge-mute  { background: #F0EDF1;         color: var(--muted); }

        /* --- Tableaux --- */
        .table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .table thead th {
            background: #FBFAFC;
            border-bottom: 1px solid var(--border);
            padding: .75rem 1rem;
            text-align: left;
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--muted);
            white-space: nowrap;
        }
        .table tbody td { padding: .75rem 1rem; border-bottom: 1px solid var(--border); }
        .table tbody tr:last-child td { border-bottom: 0; }
        .table tbody tr:hover { background: #FBFAFC; }

        /* --- Liens --- */
        .link { color: var(--prune); font-weight: 600; }
        .link:hover { color: var(--prune-hover); text-decoration: underline; }

        /* --- Navigation --- */
        .nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        .nav-link {
            padding: .5rem .875rem;
            border-radius: 9px;
            font-size: .875rem;
            font-weight: 600;
            color: var(--muted);
            transition: background-color .15s ease, color .15s ease;
        }
        .nav-link:hover { background: var(--prune-100); color: var(--prune); }
        .nav-link.is-active { background: var(--prune-100); color: var(--prune); }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 2rem;
            height: 2rem;
            border-radius: 9px;
            background: var(--prune);
            color: #FFFFFF;
            font-weight: 700;
            font-size: .8125rem;
        }

        /* --- Messages --- */
        .alert {
            border-radius: 12px;
            padding: .75rem 1rem;
            font-size: .875rem;
            font-weight: 600;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--ok-bg);  color: var(--ok);  border-color: #BFE5CC; }
        .alert-error   { background: var(--bad-bg); color: var(--bad); border-color: #F3C9C9; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

<nav class="nav sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <a href="<?= $base ?>/" class="flex items-center gap-2.5">
            <span class="brand-mark">BS</span>
            <span class="font-bold tracking-tight" style="color: var(--prune);">Bibliothèque du Savoir</span>
        </a>

        <?php if ($user): ?>
        <div class="flex flex-wrap items-center gap-1">
            <a href="<?= $base ?>/books"
               class="nav-link <?= str_starts_with($chemin, '/books') ? 'is-active' : '' ?>">Catalogue</a>

            <a href="<?= $base ?>/my-borrows"
               class="nav-link <?= $chemin === '/my-borrows' ? 'is-active' : '' ?>">Mes emprunts</a>

            <?php if ($role === 'Admin' || $role === 'Bibliothecaire'): ?>
                <a href="<?= $base ?>/categories"
                   class="nav-link <?= str_starts_with($chemin, '/categories') ? 'is-active' : '' ?>">Catégories</a>
                <a href="<?= $base ?>/borrows"
                   class="nav-link <?= str_starts_with($chemin, '/borrows') ? 'is-active' : '' ?>">Emprunts</a>
            <?php endif; ?>

            <?php if ($role === 'Admin'): ?>
                <a href="<?= $base ?>/users"
                   class="nav-link <?= str_starts_with($chemin, '/users') ? 'is-active' : '' ?>">Utilisateurs</a>
            <?php endif; ?>

            <span class="mx-2 h-5 w-px" style="background: var(--border);"></span>

            <span class="hidden sm:flex items-center gap-2">
                <span class="text-sm font-semibold"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></span>
                <span class="badge badge-brand"><?= htmlspecialchars((string) $role) ?></span>
            </span>

            <a href="<?= $base ?>/logout" class="btn btn-secondary btn-sm ml-2">Déconnexion</a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<main class="flex-1 w-full max-w-7xl mx-auto px-4 py-8">

    <?php if ($flash): ?>
    <div class="alert mb-6 <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
    <?php endif; ?>

    <?= $content ?>

</main>

</body>
</html>
