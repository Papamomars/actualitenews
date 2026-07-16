<?php require_once __DIR__ . '/../../core/Helper.php'; ?>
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
                    <?= Helper::iconeCategorie($cat['libelle']) ?> <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<main class="container main-content">
