<?php
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../core/View.php';

/**
 * Contrôleur NewsController
 * Reçoit la requête (onglet, article), interroge les modèles,
 * puis délègue l'affichage à la couche View. Ne contient aucun HTML.
 */
class NewsController
{
    private Categorie $categorieModel;
    private Article $articleModel;

    public function __construct(PDO $pdo)
    {
        $this->categorieModel = new Categorie($pdo);
        $this->articleModel   = new Article($pdo);
    }

    /**
     * Action principale : liste des articles (accueil ou catégorie) ou détail d'un article.
     */
    public function index(): void
    {
        $categories = $this->categorieModel->all();

        // Onglet actif (accueil par défaut)
        $onglet = $_GET['onglet'] ?? 'accueil';

        $categorieActive = null;
        $titrePage = 'Accueil';

        if ($onglet !== 'accueil') {
            $categorieActive = $this->categorieModel->findByLibelle($onglet);
            if ($categorieActive !== null) {
                $titrePage = $categorieActive['libelle'];
            } else {
                // Onglet inconnu -> retour à l'accueil
                $onglet = 'accueil';
            }
        }

        $articles = $this->articleModel->all($categorieActive['id'] ?? null);

        $articleDetail = null;
        if (isset($_GET['article'])) {
            $articleDetail = $this->articleModel->find((int) $_GET['article']);
        }

        View::render('accueil', [
            'categories'     => $categories,
            'onglet'         => $onglet,
            'titrePage'      => $titrePage,
            'articles'       => $articles,
            'articleDetail'  => $articleDetail,
        ]);
    }
}
