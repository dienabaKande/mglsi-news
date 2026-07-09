<?php
require 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Récupération dynamique du menu des catégories (identique sur toutes les pages)
$stmtCategories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY libelle");
$categories = $stmtCategories->fetchAll();

// Récupération de l'article demandé, avec sa catégorie
$stmt = $pdo->prepare(
    "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, c.libelle AS categorieLibelle
     FROM Article a
     JOIN Categorie c ON a.categorie = c.id
     WHERE a.id = :id"
);
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $article ? htmlspecialchars($article['titre']) : 'Article introuvable' ?> - MGLSI News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><a href="index.php">MGLSI News</a></h1>
    <nav>
        <ul>
            <li><a href="index.php">Toutes les actualités</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?categorie=<?= (int) $cat['id'] ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<main>
    <a href="index.php" class="back-link">&larr; Retour aux actualités</a>

    <?php if ($article): ?>
        <div class="article-detail">
            <span class="categorie-badge"><?= htmlspecialchars($article['categorieLibelle']) ?></span>
            <h2><?= htmlspecialchars($article['titre']) ?></h2>
            <div class="meta">
                Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?>
                <?php if ($article['dateModification'] !== $article['dateCreation']): ?>
                    &middot; Modifié le <?= date('d/m/Y à H:i', strtotime($article['dateModification'])) ?>
                <?php endif; ?>
            </div>
            <div class="contenu">
                <?= nl2br(htmlspecialchars($article['contenu'])) ?>
            </div>
        </div>
    <?php else: ?>
        <p class="no-articles">Cet article n'existe pas ou a été supprimé.</p>
    <?php endif; ?>
</main>

<footer>
    &copy; <?= date('Y') ?> MGLSI News
</footer>

</body>
</html>