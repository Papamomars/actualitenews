<?php
/**
 * Modèle Categorie
 * Représente la table `Categorie` et centralise l'accès aux données correspondantes.
 */
class Categorie
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère toutes les catégories, triées par id.
     */
    public function all(): array
    {
        $stmt = $this->pdo->query("SELECT id, libelle FROM Categorie ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    /**
     * Recherche une catégorie par son libellé (insensible à la casse).
     */
    public function findByLibelle(string $libelle): ?array
    {
        foreach ($this->all() as $cat) {
            if (mb_strtolower($cat['libelle']) === mb_strtolower($libelle)) {
                return $cat;
            }
        }
        return null;
    }
}
