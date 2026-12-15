<?php
// app/models/categorie.php : fonctions d'accès à la table categorie

// Toutes les catégories (menu du header, formulaires, backoffice)
function liste_categories() {
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

// Une catégorie ou null
function trouver_categorie($id) {
    $req = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
    $req->execute([$id]);
    $cat = $req->fetch();
    return $cat ? $cat : null;
}

// Liste du backoffice avec le nombre de produits de chaque catégorie
function liste_categories_avec_total() {
    $sql = 'SELECT c.id, c.nom, COUNT(p.id) AS total
            FROM categorie c
            LEFT JOIN produit p ON p.categorie_id = c.id
            GROUP BY c.id, c.nom
            ORDER BY c.id';
    return Flight::db()->query($sql)->fetchAll();
}

function compter_produits_categorie($id) {
    $req = Flight::db()->prepare('SELECT COUNT(*) FROM produit WHERE categorie_id = ?');
    $req->execute([$id]);
    return (int) $req->fetchColumn();
}

function ajouter_categorie($nom) {
    $req = Flight::db()->prepare('INSERT INTO categorie (nom) VALUES (?)');
    $req->execute([$nom]);
}

function modifier_categorie($id, $nom) {
    $req = Flight::db()->prepare('UPDATE categorie SET nom = ? WHERE id = ?');
    $req->execute([$nom, $id]);
}

function supprimer_categorie($id) {
    $req = Flight::db()->prepare('DELETE FROM categorie WHERE id = ?');
    $req->execute([$id]);
}

// Validation d'une catégorie : retourne la liste des messages d'erreur
function valider_categorie($nom) {
    $erreurs = [];
    if ($nom === '') {
        $erreurs[] = 'Le nom de la catégorie est obligatoire.';
    } elseif (mb_strlen($nom) > 50) {
        $erreurs[] = 'Le nom de la catégorie ne doit pas dépasser 50 caractères.';
    }
    return $erreurs;
}
