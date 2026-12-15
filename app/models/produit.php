<?php
// app/models/produit.php : fonctions d'accès aux tables produit et photo_produit

// ---------- Partie boutique ----------

// Étape 2 : produits d'une catégorie
function produits_par_categorie($idCategorie) {
    $req = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $req->execute([$idCategorie]);
    return $req->fetchAll();
}

// Derniers produits d'une catégorie (carrousels de l'accueil)
function derniers_produits($idCategorie, $limite) {
    $req = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $req->bindValue(1, $idCategorie, PDO::PARAM_INT);
    $req->bindValue(2, $limite, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll();
}

// Étape 3 : un produit (avec le nom de sa catégorie) ou null
function fiche_produit($id) {
    $req = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie
         FROM produit p
         LEFT JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $req->execute([$id]);
    $produit = $req->fetch();
    return $produit ? $produit : null;
}

// Toutes les photos d'un produit
function photos_produit($idProduit) {
    $req = Flight::db()->prepare('SELECT id, fichier FROM photo_produit WHERE produit_id = ? ORDER BY id');
    $req->execute([$idProduit]);
    return $req->fetchAll();
}

// ---------- Partie backoffice ----------

// Étape 4 : tableau de tous les produits
function liste_produits() {
    $sql = 'SELECT p.id, p.nom, p.prix, c.nom AS categorie
            FROM produit p
            LEFT JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.id';
    return Flight::db()->query($sql)->fetchAll();
}

// Insère le produit et retourne son id
function ajouter_produit($d) {
    $req = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, categorie_id) VALUES (?, ?, ?, ?, ?)'
    );
    $req->execute([$d['nom'], $d['prix'], $d['description'], $d['note'], $d['categorie_id']]);
    return (int) Flight::db()->lastInsertId();
}

// Étape 5 : mise à jour
function modifier_produit($id, $d) {
    $req = Flight::db()->prepare(
        'UPDATE produit SET nom = ?, prix = ?, description = ?, note = ?, categorie_id = ? WHERE id = ?'
    );
    $req->execute([$d['nom'], $d['prix'], $d['description'], $d['note'], $d['categorie_id'], $id]);
}

function ajouter_photo($idProduit, $fichier) {
    $req = Flight::db()->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (?, ?)');
    $req->execute([$idProduit, $fichier]);
}

// Supprime des photos d'un produit (lignes + fichiers du dossier uploads)
function supprimer_photos($idProduit, $idsPhotos) {
    $db = Flight::db();
    foreach ($idsPhotos as $idPhoto) {
        $req = $db->prepare('SELECT fichier FROM photo_produit WHERE id = ? AND produit_id = ?');
        $req->execute([$idPhoto, $idProduit]);
        $fichier = $req->fetchColumn();
        if ($fichier === false) {
            continue;
        }
        $db->prepare('DELETE FROM photo_produit WHERE id = ?')->execute([$idPhoto]);
        supprimer_fichier($fichier);
    }
}

// La colonne produit.photo contient la photo principale (celle des listes) = la première photo du produit
function maj_photo_principale($idProduit) {
    $req = Flight::db()->prepare('SELECT fichier FROM photo_produit WHERE produit_id = ? ORDER BY id LIMIT 1');
    $req->execute([$idProduit]);
    $fichier = $req->fetchColumn();
    $req = Flight::db()->prepare('UPDATE produit SET photo = ? WHERE id = ?');
    $req->execute([$fichier === false ? null : $fichier, $idProduit]);
}

// Étape 6 : suppression du produit, de ses photos (lignes et fichiers)
function supprimer_produit($id) {
    $db = Flight::db();
    $ids = array_column(photos_produit($id), 'id');
    $db->beginTransaction();
    supprimer_photos($id, $ids);
    $db->prepare('DELETE FROM produit WHERE id = ?')->execute([$id]);
    $db->commit();
}

// Étape 7 : validation d'un produit, retourne la liste des messages d'erreur
//   $d          : les données saisies
//   $nbPhotos   : nombre de photos qu'aura le produit après enregistrement
function valider_produit($d, $nbPhotos) {
    $erreurs = [];

    if ($d['nom'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    if ($d['prix'] === '' || !is_numeric($d['prix'])) {
        $erreurs[] = 'Le prix doit être un nombre.';
    } elseif ((float) $d['prix'] <= 0) {
        $erreurs[] = 'Le prix doit être supérieur à 0.';
    }

    if ($d['note'] < 1 || $d['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }

    if (trouver_categorie($d['categorie_id']) === null) {
        $erreurs[] = 'Choisissez une catégorie valide.';
    }

    if ($nbPhotos < 2) {
        $erreurs[] = 'Le produit doit avoir au moins 2 photos.';
    }

    return $erreurs;
}
