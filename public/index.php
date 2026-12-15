<?php
require __DIR__ . '/../vendor/autoload.php';

// Connexion SQLite partagée
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/shop.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
require __DIR__ . '/../app/models/UserModel.php';
require __DIR__ . '/../app/models/CategorieModel.php';
session_start();
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Login / logout
// Flight::route('GET /login', function () {
//     Flight::render('login');
// });
// Flight::route('POST /login', function () {
//     $req = Flight::request()->data;
//     if (UserModel::authenticate((string) $req->login, (string) $req->password)) {
//         session_regenerate_id(true);
//         $_SESSION['user'] = $req->login;
//         Flight::redirect('/');
//         return;
//     }
//     Flight::render('login', ['error' => 'Identifiants incorrects']);
// });
// Flight::route('GET /logout', function () {
//     $_SESSION = [];
//     session_destroy();
//     Flight::redirect('/login');
// });

// // Protège toutes les autres routes
// Flight::before('start', function () {
//     $path = parse_url(Flight::request()->url, PHP_URL_PATH);
//     if (!isset($_SESSION['user']) && !in_array($path, ['/login'], true)) {
//         Flight::redirect('/login');
//         exit;
//     }
// });

// // Liste
// Flight::route('GET /', function () {
//     $etudiants = Flight::db()->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
//     Flight::render('liste', ['etudiants' => $etudiants]);
// });

// Home
// Rendu commun : header + footer + contenu injectés dans le layout
function page(string $vue, array $donnees = [], string $titre = ''): void
{
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

// Home
Flight::route('/', function () {
    page('home', [], 'Accueil');
});

// Fiche
// Flight::route('GET /etudiant/@id:[0-9]+', function ($id) {
//     $st = Flight::db()->prepare('SELECT * FROM etudiant WHERE id = ?');
//     $st->execute([$id]);
//     $etudiant = $st->fetch();
//     if (!$etudiant) {
//         Flight::notFound();
//         return;
//     }
//     Flight::render('fiche', ['e' => $etudiant]);
// });

Flight::start();
// Liste des catégories
Flight::route('GET /categories', function () {

    $categories = CategorieModel::liste_categories();

    Flight::render('categories', [
        'categories' => $categories
    ]);

});
