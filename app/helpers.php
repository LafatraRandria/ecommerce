<?php
// app/helpers.php : petites fonctions utilisées par les routes et les vues

// Dossier où sont enregistrées les photos ajoutées depuis le backoffice
define('UPLOADS_DIR', __DIR__ . '/../public/uploads');

// Échappe un texte avant de l'afficher
function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Prix affiché avec 2 décimales
function prix_fmt($prix) {
    return number_format((float) $prix, 2, '.', '');
}

// URL d'une photo : /uploads/... si elle a été ajoutée depuis le backoffice, sinon image du template
function photo_url($fichier) {
    $fichier = basename((string) $fichier);
    if ($fichier !== '' && is_file(UPLOADS_DIR . '/' . $fichier)) {
        return '/uploads/' . rawurlencode($fichier);
    }
    return '/assets/images/' . rawurlencode($fichier);
}

// Les étoiles d'une note (1 à 5), même HTML que dans le template
function etoiles($note) {
    $html = '';
    for ($i = 0; $i < (int) $note; $i++) {
        $html .= '<li><i class="fa fa-star"></i></li>';
    }
    return $html;
}

// Lien vers la catégorie placée à la position $i dans le menu (ou # s'il n'y en a pas)
function lien_categorie($categories, $i) {
    return isset($categories[$i]) ? '/categorie/' . (int) $categories[$i]['id'] : '#';
}

// Fonction de rendu commune (étape 0) : header, footer et contenu injectés dans le layout.
// Le header reçoit toujours $categories (étape 1).
function page($vue, $donnees = [], $titre = 'Hexashop') {
    $categories = liste_categories();
    $donnees['categories'] = $categories;

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

// Même principe pour le backoffice, avec un layout simple
function admin_page($vue, $donnees = [], $titre = 'Backoffice') {
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $titre]);
}

// ---------- Photos envoyées par formulaire ----------

// Récupère les images valides de <input type="file" name="photos[]" multiple>
// Retourne [liste des fichiers valides, liste des erreurs]
function fichiers_envoyes($champ = 'photos') {
    $valides = [];
    $erreurs = [];

    if (!isset($_FILES[$champ]) || !is_array($_FILES[$champ]['name'])) {
        return [$valides, $erreurs];
    }

    $f = $_FILES[$champ];
    foreach ($f['name'] as $i => $nom) {
        if ($f['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue; // aucun fichier choisi
        }
        if ($f['error'][$i] !== UPLOAD_ERR_OK) {
            $erreurs[] = 'Le fichier « ' . $nom . ' » n\'a pas pu être envoyé.';
            continue;
        }
        $ext = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
        $extensionsOk = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $extensionsOk, true) || @getimagesize($f['tmp_name'][$i]) === false) {
            $erreurs[] = '« ' . $nom . ' » n\'est pas une image valide (jpg, png, gif ou webp).';
            continue;
        }
        $valides[] = ['tmp' => $f['tmp_name'][$i], 'ext' => $ext];
    }

    return [$valides, $erreurs];
}

// Déplace une photo vers public/uploads sous un nom unique et retourne ce nom
function enregistrer_fichier($fichier) {
    $nom = bin2hex(random_bytes(8)) . '.' . $fichier['ext'];
    move_uploaded_file($fichier['tmp'], UPLOADS_DIR . '/' . $nom);
    return $nom;
}

// Supprime un fichier de public/uploads (les images du template ne sont jamais touchées)
function supprimer_fichier($nom) {
    $chemin = UPLOADS_DIR . '/' . basename($nom);
    if (is_file($chemin)) {
        unlink($chemin);
    }
}
