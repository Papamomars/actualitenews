<?php if ($articleDetail): ?>
    <!-- ======= VUE DÉTAIL D'UN ARTICLE ======= -->
    <a href="index.php?onglet=<?= htmlspecialchars($onglet) ?>" class="back-link">&larr; Retour aux articles</a>

    <article class="article-detail">
        <span class="badge"><?= Helper::iconeCategorie($articleDetail['categorie_libelle'] ?? '') ?> <?= htmlspecialchars($articleDetail['categorie_libelle'] ?? 'Non classé') ?></span>
        <h1><?= htmlspecialchars($articleDetail['titre']) ?></h1>
        <p class="meta">
            Publié le <?= Helper::formaterDate($articleDetail['dateCreation']) ?>
            <?php if ($articleDetail['dateModification'] !== $articleDetail['dateCreation']): ?>
                · Modifié le <?= Helper::formaterDate($articleDetail['dateModification']) ?>
            <?php endif; ?>
        </p>
        <div class="article-content">
            <?= nl2br(htmlspecialchars($articleDetail['contenu'])) ?>
        </div>
    </article>

<?php else: ?>
    <!-- ======= LISTE DES ARTICLES ======= -->
    <div class="page-title">
        <h1><?= $onglet === 'accueil' ? '🏠 Toutes les actualités' : Helper::iconeCategorie($titrePage) . ' ' . htmlspecialchars($titrePage) ?></h1>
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
                            <?= Helper::iconeCategorie($article['categorie_libelle'] ?? '') ?>
                            <?= htmlspecialchars($article['categorie_libelle'] ?? 'Non classé') ?>
                        </span>
                    </div>
                    <h2><?= htmlspecialchars($article['titre']) ?></h2>
                    <p class="excerpt"><?= htmlspecialchars(Helper::extrait($article['contenu'])) ?></p>
                    <div class="card-footer">
                        <span class="date">🕒 <?= Helper::formaterDate($article['dateCreation']) ?></span>
                        <span class="read-more">Lire la suite →</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
