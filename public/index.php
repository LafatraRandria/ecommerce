<?php
// public/index.php : point d'entrée unique (routes)
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// Page introuvable (utilisée par Flight::notFound())
Flight::map('notFound', function () {
    ob_start();
    page('404', [], 'Page introuvable');
    $html = ob_get_clean();
    Flight::response()->clearBody()->status(404)->write($html)->send();
});

// =====================================================================
// Boutique
// =====================================================================

// Accueil : bannière + un carrousel par catégorie (les 3 premières)
Flight::route('/', function () {
    $sections = [];
    foreach (array_slice(liste_categories(), 0, 3) as $cat) {
        $sections[] = [
            'categorie' => $cat,
            'produits'  => derniers_produits($cat['id'], 6),
        ];
    }
    page('home', ['sections' => $sections], 'Accueil');
});

// Étape 2 : produits d'une catégorie
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie($id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $produits = produits_par_categorie($id);
    page('produits', ['categorie' => $categorie, 'produits' => $produits], $categorie['nom']);
});

// Étape 3 : fiche produit
Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $photos = photos_produit($id);
    if (!$photos && $produit['photo']) {
        $photos = [['id' => 0, 'fichier' => $produit['photo']]];
    }
    page('fiche', ['produit' => $produit, 'photos' => $photos], $produit['nom']);
});

// =====================================================================
// Backoffice : produits (étapes 4 à 7)
// =====================================================================

Flight::route('/admin', function () {
    Flight::redirect('/admin/produits');
});

// Étape 4 : liste
Flight::route('GET /admin/produits', function () {
    admin_page('admin/produits_liste', ['produits' => liste_produits()], 'Produits');
});

// Lit les champs du formulaire produit
function donnees_formulaire_produit() {
    $d = Flight::request()->data;
    return [
        'nom'          => trim((string) $d->nom),
        'prix'         => trim((string) $d->prix),
        'description'  => trim((string) $d->description),
        'note'         => (int) $d->note,
        'categorie_id' => (int) $d->categorie_id,
    ];
}

// Étape 4 : formulaire d'ajout
Flight::route('GET /admin/produits/ajout', function () {
    $produit = ['nom' => '', 'prix' => '', 'description' => '', 'note' => 5, 'categorie_id' => 0];
    admin_page('admin/produit_form', [
        'titre_page' => 'Ajouter un produit',
        'action'     => '/admin/produits/ajout',
        'produit'    => $produit,
        'photos'     => [],
        'erreurs'    => [],
        'categories' => liste_categories(),
    ], 'Ajouter un produit');
});

// Étape 4 + 7 : enregistrement (validation, photos, redirection)
Flight::route('POST /admin/produits/ajout', function () {
    $produit = donnees_formulaire_produit();
    [$fichiers, $erreursFichiers] = fichiers_envoyes('photos');

    $erreurs = array_merge(valider_produit($produit, count($fichiers)), $erreursFichiers);

    if ($erreurs) {
        // On réaffiche le formulaire avec les messages et les valeurs saisies, rien n'est enregistré
        admin_page('admin/produit_form', [
            'titre_page' => 'Ajouter un produit',
            'action'     => '/admin/produits/ajout',
            'produit'    => $produit,
            'photos'     => [],
            'erreurs'    => $erreurs,
            'categories' => liste_categories(),
        ], 'Ajouter un produit');
        return;
    }

    $id = ajouter_produit($produit);
    foreach ($fichiers as $fichier) {
        ajouter_photo($id, enregistrer_fichier($fichier));
    }
    maj_photo_principale($id);

    Flight::redirect('/admin/produits');
});

// Étape 5 : formulaire de modification (même vue que l'ajout)
Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    admin_page('admin/produit_form', [
        'titre_page' => 'Modifier le produit',
        'action'     => '/admin/produits/' . (int) $id . '/modifier',
        'produit'    => $produit,
        'photos'     => photos_produit($id),
        'erreurs'    => [],
        'categories' => liste_categories(),
    ], 'Modifier le produit');
});

// Étape 5 + 6 + 7 : mise à jour
Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    if (!fiche_produit($id)) {
        Flight::notFound();
        return;
    }

    $produit = donnees_formulaire_produit();
    $photosActuelles = photos_produit($id);

    // Photos cochées pour suppression (uniquement celles qui appartiennent à ce produit)
    $idsActuels = array_column($photosActuelles, 'id');
    $coches = $_POST['suppr_photos'] ?? [];
    $coches = is_array($coches) ? array_map('intval', $coches) : [];
    $coches = array_values(array_intersect($coches, $idsActuels));

    [$fichiers, $erreursFichiers] = fichiers_envoyes('photos');

    // Nombre de photos après enregistrement
    $nbPhotos = count($photosActuelles) - count($coches) + count($fichiers);
    $erreurs = array_merge(valider_produit($produit, $nbPhotos), $erreursFichiers);

    if ($erreurs) {
        admin_page('admin/produit_form', [
            'titre_page' => 'Modifier le produit',
            'action'     => '/admin/produits/' . (int) $id . '/modifier',
            'produit'    => $produit,
            'photos'     => $photosActuelles,
            'erreurs'    => $erreurs,
            'categories' => liste_categories(),
        ], 'Modifier le produit');
        return;
    }

    modifier_produit($id, $produit);
    supprimer_photos($id, $coches);
    foreach ($fichiers as $fichier) {
        ajouter_photo($id, enregistrer_fichier($fichier));
    }
    maj_photo_principale($id);

    Flight::redirect('/admin/produits');
});

// Étape 6 : suppression (POST uniquement, jamais en GET)
Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function ($id) {
    if (fiche_produit($id)) {
        supprimer_produit($id);
    }
    Flight::redirect('/admin/produits');
});

// =====================================================================
// Backoffice : catégories (étape 7)
// =====================================================================

Flight::route('GET /admin/categories', function () {
    admin_page('admin/categories_liste', [
        'categories' => liste_categories_avec_total(),
        'erreur'     => '',
    ], 'Catégories');
});

Flight::route('GET /admin/categories/ajout', function () {
    admin_page('admin/categorie_form', [
        'titre_page' => 'Ajouter une catégorie',
        'action'     => '/admin/categories/ajout',
        'nom'        => '',
        'erreurs'    => [],
    ], 'Ajouter une catégorie');
});

Flight::route('POST /admin/categories/ajout', function () {
    $nom = trim((string) Flight::request()->data->nom);
    $erreurs = valider_categorie($nom);

    if ($erreurs) {
        admin_page('admin/categorie_form', [
            'titre_page' => 'Ajouter une catégorie',
            'action'     => '/admin/categories/ajout',
            'nom'        => $nom,
            'erreurs'    => $erreurs,
        ], 'Ajouter une catégorie');
        return;
    }

    ajouter_categorie($nom);
    Flight::redirect('/admin/categories');
});

Flight::route('GET /admin/categories/@id:[0-9]+/modifier', function ($id) {
    $cat = trouver_categorie($id);
    if (!$cat) {
        Flight::notFound();
        return;
    }
    admin_page('admin/categorie_form', [
        'titre_page' => 'Modifier la catégorie',
        'action'     => '/admin/categories/' . (int) $id . '/modifier',
        'nom'        => $cat['nom'],
        'erreurs'    => [],
    ], 'Modifier la catégorie');
});

Flight::route('POST /admin/categories/@id:[0-9]+/modifier', function ($id) {
    if (!trouver_categorie($id)) {
        Flight::notFound();
        return;
    }
    $nom = trim((string) Flight::request()->data->nom);
    $erreurs = valider_categorie($nom);

    if ($erreurs) {
        admin_page('admin/categorie_form', [
            'titre_page' => 'Modifier la catégorie',
            'action'     => '/admin/categories/' . (int) $id . '/modifier',
            'nom'        => $nom,
            'erreurs'    => $erreurs,
        ], 'Modifier la catégorie');
        return;
    }

    modifier_categorie($id, $nom);
    Flight::redirect('/admin/categories');
});

// Une catégorie qui contient des produits ne peut pas être supprimée
Flight::route('POST /admin/categories/@id:[0-9]+/supprimer', function ($id) {
    $cat = trouver_categorie($id);
    if (!$cat) {
        Flight::redirect('/admin/categories');
        return;
    }

    $total = compter_produits_categorie($id);
    if ($total > 0) {
        admin_page('admin/categories_liste', [
            'categories' => liste_categories_avec_total(),
            'erreur'     => 'Impossible de supprimer la catégorie « ' . $cat['nom'] . ' » : elle contient '
                          . $total . ' produit(s). Supprimez ou déplacez d\'abord ses produits.',
        ], 'Catégories');
        return;
    }

    supprimer_categorie($id);
    Flight::redirect('/admin/categories');
});

Flight::start();
