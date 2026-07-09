<?php $titrePage = ($article ? $article['titre'] : 'Article introuvable') . ' - MGLSI News'; ?>
<?php require __DIR__ . '/partials/header.php'; ?>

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

<?php require __DIR__ . '/partials/footer.php'; ?>