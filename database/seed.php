<?php

declare(strict_types=1);

/**
 * Initialise la base de données avec les données de démonstration.
 *
 * Usage :
 *     php database/seed.php
 */

// Charge les helpers de l'application, notamment env() et la lecture du .env,
// utilisés par les fichiers de configuration.
require __DIR__ . '/../bootstrap/autoload.php';

$config = require __DIR__ . '/../config/database.php';


/**
 * Établit la connexion à PostgreSQL.
 */
$pdo = new PDO(
    sprintf(
        'pgsql:host=%s;port=%s;dbname=%s',
        $config['host'],
        $config['port'],
        $config['dbname']
    ),
    $config['user'],
    $config['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

echo "Connexion à PostgreSQL réussie.\n";


/**
 * Initialise le schéma de la base à partir du fichier SQL.
 */
echo "Création des tables...\n";

$schema = file_get_contents(__DIR__ . '/schema.sql');

if ($schema === false) {
    throw new RuntimeException('Impossible de lire le fichier schema.sql.');
}

// PostgreSQL accepte plusieurs instructions en un seul appel : on exécute
// donc le fichier tel quel. Découper sur les « ; » couperait aussi ceux
// présents dans les commentaires du fichier.
$pdo->exec($schema);

echo "Tables créées.\n";


/**
 * Supprime les données existantes afin de rendre le seed reproductible.
 */
echo "Nettoyage des données existantes...\n";

$pdo->exec('TRUNCATE TABLE
    remember_tokens,
    borrows,
    books,
    categories,
    users,
    roles
    RESTART IDENTITY CASCADE
');

echo "Nettoyage terminé.\n";


/**
 * Insère les rôles et conserve leurs identifiants pour les relations.
 */
$insertRole = $pdo->prepare(
    'INSERT INTO roles (libelle)
     VALUES (?)
     RETURNING id'
);

$roleIds = [];

foreach (['Admin', 'Bibliothecaire', 'Lecteur'] as $role) {
    $insertRole->execute([$role]);
    $roleIds[$role] = (int) $insertRole->fetchColumn();
}

echo "Rôles insérés.\n";


/**
 * Insère les utilisateurs de démonstration.
 *
 * Les mots de passe sont systématiquement hachés avant stockage.
 */
$insertUser = $pdo->prepare(
    'INSERT INTO users (
        nom,
        prenom,
        email,
        password,
        telephone,
        role_id
    )
    VALUES (?, ?, ?, ?, ?, ?)
    RETURNING id'
);

$users = [
    ['Dupont', 'Jean', 'admin@biblio.fr', 'admin123', '06 11 22 33 44', 'Admin'],
    ['Lambert', 'Marie', 'biblio@biblio.fr', 'biblio123', '06 22 33 44 55', 'Bibliothecaire'],
    ['Martin', 'Alice', 'alice.martin@mail.fr', 'lecteur123', '06 33 44 55 66', 'Lecteur'],
    ['Bernard', 'Lucas', 'lucas.bernard@mail.fr', 'lecteur123', '06 44 55 66 77', 'Lecteur'],
    ['Dubois', 'Emma', 'emma.dubois@mail.fr', 'lecteur123', '06 55 66 77 88', 'Lecteur'],
];

$userIdByIndex = [];

foreach (
    $users as $index => [$nom, $prenom, $email, $password, $telephone, $role]
) {
    $insertUser->execute([
        $nom,
        $prenom,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        $telephone,
        $roleIds[$role],
    ]);

    $userIdByIndex[$index] = (int) $insertUser->fetchColumn();
}

echo 'Utilisateurs insérés : ' . count($users) . ".\n";


/**
 * Insère les catégories et conserve leurs identifiants.
 */
$insertCategory = $pdo->prepare(
    'INSERT INTO categories (libelle, description)
     VALUES (?, ?)
     RETURNING id'
);

$categories = [
    ['Romans', 'Romans et littérature générale.'],
    ['Science-Fiction', 'Science-fiction et fantasy.'],
    ['Histoire', 'Livres d\'histoire et de société.'],
    ['Jeunesse', 'Livres pour enfants et adolescents.'],
    ['Informatique', 'Développement, programmation et systèmes.'],
];

$categoryIdByLibelle = [];

foreach ($categories as [$libelle, $description]) {
    $insertCategory->execute([
        $libelle,
        $description,
    ]);

    $categoryIdByLibelle[$libelle] = (int) $insertCategory->fetchColumn();
}

echo 'Catégories insérées : ' . count($categories) . ".\n";


/**
 * Insère les livres et associe chaque livre à sa catégorie.
 */
$insertBook = $pdo->prepare(
    'INSERT INTO books (
        isbn,
        titre,
        auteur,
        description,
        date_publication,
        quantite,
        categorie_id
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)
    RETURNING id'
);

$books = [
    [
        '978-2070368228',
        'Le Petit Prince',
        'Antoine de Saint-Exupéry',
        'Un aviateur rencontre un petit prince venu d\'une autre planète.',
        '1943-04-06',
        4,
        'Jeunesse',
    ],
    [
        '978-2253152563',
        '1984',
        'George Orwell',
        'Une dystopie sur la surveillance de masse et la pensée unique.',
        '1949-06-08',
        2,
        'Science-Fiction',
    ],
    [
        '978-2253258364',
        'Les Misérables',
        'Victor Hugo',
        'Le destin de Jean Valjean dans la France du XIXe siècle.',
        '1862-04-03',
        3,
        'Romans',
    ],
    [
        '978-2070612758',
        'L\'Étranger',
        'Albert Camus',
        'Le récit d\'un homme étranger au monde qui l\'entoure.',
        '1942-05-19',
        5,
        'Romans',
    ],
    [
        '978-2266286327',
        'Harry Potter à l\'école des sorciers',
        'J.K. Rowling',
        'Le premier tome des aventures du jeune sorcier.',
        '1997-06-26',
        4,
        'Jeunesse',
    ],
    [
        '978-2290356650',
        'Fondation',
        'Isaac Asimov',
        'La saga fondatrice de la science-fiction moderne.',
        '1951-01-01',
        0,
        'Science-Fiction',
    ],
    [
        '978-2081416813',
        'Sapiens : une brève histoire de l\'humanité',
        'Yuval Noah Harari',
        'Un panorama de l\'histoire de l\'humanité.',
        '2011-09-01',
        3,
        'Histoire',
    ],
    [
        '978-2020323411',
        'Vingt mille lieues sous les mers',
        'Jules Verne',
        'Les aventures du capitaine Nemo à bord du Nautilus.',
        '1870-01-01',
        3,
        'Romans',
    ],
    [
        '978-2807307331',
        'Apprendre PHP 8',
        'Philippe Martin',
        'Un guide pratique pour maîtriser PHP 8 et la POO.',
        '2021-03-15',
        2,
        'Informatique',
    ],
    [
        '978-2070423530',
        'La Peste',
        'Albert Camus',
        'La ville d\'Oran face à une épidémie de peste.',
        '1947-06-10',
        1,
        'Romans',
    ],
];

$bookIdByIsbn = [];

foreach (
    $books as [$isbn, $titre, $auteur, $description, $date, $quantite, $categorie]
) {
    $insertBook->execute([
        $isbn,
        $titre,
        $auteur,
        $description,
        $date,
        $quantite,
        $categoryIdByLibelle[$categorie],
    ]);

    $bookIdByIsbn[$isbn] = (int) $insertBook->fetchColumn();
}

echo 'Livres insérés : ' . count($books) . ".\n";


/**
 * Insère les emprunts de démonstration.
 *
 * Les dates sont calculées dynamiquement à partir de la date courante.
 */
$insertBorrow = $pdo->prepare(
    'INSERT INTO borrows (
        user_id,
        book_id,
        date_emprunt,
        date_retour_prevue,
        date_retour,
        statut
    )
    VALUES (?, ?, ?, ?, ?, ?)'
);

$borrows = [
    [2, '978-2253152563', 10, 0],
    [2, '978-2070368228', 5, 0],
    [3, '978-2290356650', 2, 0],
    [2, '978-2253258364', 30, 10],
    [3, '978-2266286327', 20, 5],
];

foreach (
    $borrows as [$userIndex, $isbn, $daysAgo, $returnedDaysAgo]
) {
    $dateEmprunt = date(
        'Y-m-d',
        strtotime("-$daysAgo days")
    );

    $dateRetourPrevue = date(
        'Y-m-d',
        strtotime($dateEmprunt . ' +21 days')
    );

    $dateRetour = $returnedDaysAgo > 0
        ? date(
            'Y-m-d',
            strtotime("-$returnedDaysAgo days")
        )
        : null;

    $statut = $dateRetour === null
        ? 'en_cours'
        : 'retourne';

    $insertBorrow->execute([
        $userIdByIndex[$userIndex],
        $bookIdByIsbn[$isbn],
        $dateEmprunt,
        $dateRetourPrevue,
        $dateRetour,
        $statut,
    ]);
}

echo 'Emprunts insérés : ' . count($borrows) . ".\n";


/**
 * Affiche les informations de connexion des comptes de démonstration.
 */
echo "\n";
echo "Initialisation terminée avec succès !\n";
echo "\n";
echo "Comptes de démonstration :\n";
echo "  - Admin          : admin@biblio.fr / admin123\n";
echo "  - Bibliothécaire : biblio@biblio.fr / biblio123\n";
echo "  - Lecteur        : alice.martin@mail.fr / lecteur123\n";