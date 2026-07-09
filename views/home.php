<?php $titrePage = 'MGLSI News'; ?>
<?php require __DIR__ . '/partials/header.php'; ?>

<h2 class="page-title">
    <?php if (($categorieId ?? 0) > 0): ?>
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

<?php require __DIR__ . '/partials/footer.php'; ?>