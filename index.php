<?php
require 'config.php';

// Récupération dynamique de toutes les catégories (pour le menu)
$stmtCategories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY libelle");
$categories = $stmtCategories->fetchAll();

// Catégorie sélectionnée (0 ou absente = toutes les actualités)
$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

if ($categorieId > 0) {
    // Filtrage par catégorie
    $stmtArticles = $pdo->prepare(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorieLibelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = :categorieId
         ORDER BY a.dateCreation DESC"
    );
    $stmtArticles->execute(['categorieId' => $categorieId]);
} else {
    // Toutes les actualités
    $stmtArticles = $pdo->query(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorieLibelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC"
    );
}

$articles = $stmtArticles->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><a href="index.php">MGLSI News</a></h1>
    <nav>
        <ul>
            <li>
                <a href="index.php" class="<?= $categorieId === 0 ? 'active' : '' ?>">
                    Toutes les actualités
                </a>
            </li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?categorie=<?= (int) $cat['id'] ?>"
                       class="<?= $categorieId === (int) $cat['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<main>
    <h2 class="page-title">
        <?php if ($categorieId > 0): ?>
            Actualités - <?= htmlspecialchars($articles[0]['categorieLibelle'] ?? '') ?>
        <?php else: ?>
            Toutes les actualités
        <?php endif; ?>
    </h2>

    <?php if (empty($articles)): ?>
        <p class="no-articles">Aucune actualité disponible pour le moment.</p>
    <?php else: ?>
        <div class="articles-grid">
            <?php foreach ($articles as $article): ?>
                <div class="card">
                    <span class="categorie-badge">
                        <?= htmlspecialchars($article['categorieLibelle']) ?>
                    </span>
                    <h2>
                        <a href="article.php?id=<?= (int) $article['id'] ?>">
                            <?= htmlspecialchars($article['titre']) ?>
                        </a>
                    </h2>
                    <p>
                        <?php
                        $extrait = mb_substr(strip_tags($article['contenu']), 0, 150);
                        echo htmlspecialchars($extrait) . '...';
                        ?>
                    </p>
                    <div class="meta">
                        <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    &copy; <?= date('Y') ?> MGLSI News
</footer>

</body>
</html>