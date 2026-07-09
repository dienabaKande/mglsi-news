<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titrePage ?? 'MGLSI News' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><a href="index.php">Actualités Polytechniciennes</a></h1>
    <nav>
        <ul>
            <li>
                <a href="index.php" class="<?= ($categorieId ?? 0) === 0 ? 'active' : '' ?>">
                    Toutes les actualités
                </a>
            </li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?categorie=<?= (int) $cat['id'] ?>"
                       class="<?= ($categorieId ?? 0) === (int) $cat['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<main>