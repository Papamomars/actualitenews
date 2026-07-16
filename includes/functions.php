<?php
require_once __DIR__ . '/db.php';

/**
 * Récupère la liste de toutes les catégories
 */
function getCategories(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY id ASC");
    return $stmt->fetchAll();
}

/**
 * Récupère les articles.
 * Si $categorieId est null => tous les articles (Accueil)
 * Sinon => articles de la catégorie demandée
 */
function getArticles(PDO $pdo, ?int $categorieId = null): array
{
    if ($categorieId === null) {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                       c.libelle AS categorie_libelle
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                ORDER BY a.dateCreation DESC";
        $stmt = $pdo->query($sql);
    } else {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                       c.libelle AS categorie_libelle
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                WHERE a.categorie = :categorieId
                ORDER BY a.dateCreation DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['categorieId' => $categorieId]);
    }

    return $stmt->fetchAll();
}

/**
 * Récupère un article unique par son id
 */
function getArticleById(PDO $pdo, int $id): ?array
{
    $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                   c.libelle AS categorie_libelle
            FROM Article a
            LEFT JOIN Categorie c ON a.categorie = c.id
            WHERE a.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch();
    return $result ?: null;
}

/**
 * Génère un extrait du contenu d'un article
 */
function extrait(string $texte, int $longueur = 180): string
{
    $texte = trim(strip_tags($texte));
    if (mb_strlen($texte) <= $longueur) {
        return $texte;
    }
    return mb_substr($texte, 0, $longueur) . '...';
}

/**
 * Formate une date au format français
 */
function formaterDate(string $date): string
{
    $timestamp = strtotime($date);
    $mois = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
        5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
        9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
    ];
    $jour = date('d', $timestamp);
    $moisNum = (int) date('n', $timestamp);
    $annee = date('Y', $timestamp);
    $heure = date('H:i', $timestamp);
    return "$jour {$mois[$moisNum]} $annee à $heure";
}

/**
 * Associe une icône à chaque catégorie (emoji, simple et sans dépendance)
 */
function iconeCategorie(string $libelle): string
{
    $icones = [
        'Sport'     => '⚽',
        'Santé'     => '🩺',
        'Education' => '🎓',
        'Politique' => '🏛️',
    ];
    return $icones[$libelle] ?? '📰';
}
