<?php
/**
 * Modèle Article
 * Représente la table `Article` et centralise l'accès aux données correspondantes.
 */
class Article
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère les articles.
     * Si $categorieId est null => tous les articles (Accueil)
     * Sinon => articles de la catégorie demandée
     */
    public function all(?int $categorieId = null): array
    {
        if ($categorieId === null) {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                           c.libelle AS categorie_libelle
                    FROM Article a
                    LEFT JOIN Categorie c ON a.categorie = c.id
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->pdo->query($sql);
        } else {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                           c.libelle AS categorie_libelle
                    FROM Article a
                    LEFT JOIN Categorie c ON a.categorie = c.id
                    WHERE a.categorie = :categorieId
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['categorieId' => $categorieId]);
        }

        return $stmt->fetchAll();
    }

    /**
     * Récupère un article unique par son id.
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                       c.libelle AS categorie_libelle
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                WHERE a.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
