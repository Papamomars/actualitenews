<?php
require_once __DIR__ . '/includes/functions.php';

// Récupération des catégories depuis la base
$categories = getCategories($pdo);

// Onglet actif (accueil par défaut)
$onglet = $_GET['onglet'] ?? 'accueil';

// Déterminer la catégorie correspondant à l'onglet
$categorieActive = null;
$titrePage = 'Accueil';

if ($onglet !== 'accueil') {
    foreach ($categories as $cat) {
        if (mb_strtolower($cat['libelle']) === mb_strtolower($onglet)) {
            $categorieActive = $cat;
            $titrePage = $cat['libelle'];
            break;
        }
    }
    // Si l'onglet demandé n'existe pas, on retombe sur l'accueil
    if ($categorieActive === null) {
        $onglet = 'accueil';
    }
}

// Récupération des articles selon l'onglet
$articles = getArticles($pdo, $categorieActive['id'] ?? null);

// Vue détail d'un article ?
$articleDetail = null;
if (isset($_GET['article'])) {
    $articleDetail = getArticleById($pdo, (int) $_GET['article']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Actualités Polytechniciennes — <?= htmlspecialchars($titrePage) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <span class="logo-icon">📡</span>
            <span class="logo-text">Actualités <strong>Polytechniciennes</strong></span>
        </a>
        <button class="burger" id="burger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <nav class="tabs" id="tabs">
        <div class="container tabs-inner">
            <a href="index.php?onglet=accueil" class="tab <?= $onglet === 'accueil' ? 'active' : '' ?>">
                🏠 Accueil
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?onglet=<?= urlencode(mb_strtolower($cat['libelle'])) ?>"
                   class="tab <?= (mb_strtolower($onglet) === mb_strtolower($cat['libelle'])) ? 'active' : '' ?>">
                    <?= iconeCategorie($cat['libelle']) ?> <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<main class="container main-content">

    <?php if ($articleDetail): ?>
        <!-- ======= VUE DÉTAIL D'UN ARTICLE ======= -->
        <a href="index.php?onglet=<?= htmlspecialchars($onglet) ?>" class="back-link">&larr; Retour aux articles</a>

        <article class="article-detail">
            <span class="badge"><?= iconeCategorie($articleDetail['categorie_libelle'] ?? '') ?> <?= htmlspecialchars($articleDetail['categorie_libelle'] ?? 'Non classé') ?></span>
            <h1><?= htmlspecialchars($articleDetail['titre']) ?></h1>
            <p class="meta">
                Publié le <?= formaterDate($articleDetail['dateCreation']) ?>
                <?php if ($articleDetail['dateModification'] !== $articleDetail['dateCreation']): ?>
                    · Modifié le <?= formaterDate($articleDetail['dateModification']) ?>
                <?php endif; ?>
            </p>
            <div class="article-content">
                <?= nl2br(htmlspecialchars($articleDetail['contenu'])) ?>
            </div>
        </article>

    <?php else: ?>
        <!-- ======= LISTE DES ARTICLES ======= -->
        <div class="page-title">
            <h1><?= $onglet === 'accueil' ? '🏠 Toutes les actualités' : iconeCategorie($titrePage) . ' ' . htmlspecialchars($titrePage) ?></h1>
            <p class="subtitle">
                <?= count($articles) ?> article<?= count($articles) > 1 ? 's' : '' ?>
                <?= $onglet === 'accueil' ? 'publiés au total' : 'dans cette catégorie' ?>
            </p>
        </div>

        <?php if (empty($articles)): ?>
            <div class="empty-state">
                <p>😕 Aucun article disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($articles as $article): ?>
                    <a href="index.php?onglet=<?= htmlspecialchars($onglet) ?>&article=<?= $article['id'] ?>" class="article-card">
                        <div class="card-top">
                            <span class="badge">
                                <?= iconeCategorie($article['categorie_libelle'] ?? '') ?>
                                <?= htmlspecialchars($article['categorie_libelle'] ?? 'Non classé') ?>
                            </span>
                        </div>
                        <h2><?= htmlspecialchars($article['titre']) ?></h2>
                        <p class="excerpt"><?= htmlspecialchars(extrait($article['contenu'])) ?></p>
                        <div class="card-footer">
                            <span class="date">🕒 <?= formaterDate($article['dateCreation']) ?></span>
                            <span class="read-more">Lire la suite →</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Actualités Polytechniciennes — ESP/UCAD · Projet MGLSI</p>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
