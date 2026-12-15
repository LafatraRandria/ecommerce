<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Backoffice</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <a class="navbar-brand" href="/admin/produits">Backoffice</a>
        <ul class="navbar-nav mr-auto">
            <li class="nav-item"><a class="nav-link" href="/admin/produits">Produits</a></li>
            <li class="nav-item"><a class="nav-link" href="/admin/categories">Catégories</a></li>
        </ul>
        <a class="nav-link text-light" href="/">Voir la boutique</a>
    </nav>

    <div class="container mb-5">
        <?= $contenu ?>
    </div>
</body>
</html>
