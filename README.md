# Actualités Polytechniciennes — Version MVC

Même application que la version "sans MVC" (mêmes fonctionnalités, même base de
données, même design), mais réorganisée selon le pattern **Modèle-Vue-Contrôleur**.

## Structure du projet

```
mglsi_news_mvc/
├── index.php                      # Front controller : point d'entrée unique
├── mglsi_news.sql                 # Script de création de la base de données (inchangé)
├── config/
│   └── database.php                # Classe Database (connexion PDO, singleton)
├── models/
│   ├── Categorie.php                # Modèle Categorie (accès table Categorie)
│   └── Article.php                  # Modèle Article (accès table Article)
├── controllers/
│   └── NewsController.php           # Contrôleur : logique de la requête, aucun HTML/SQL direct
├── core/
│   ├── View.php                     # Moteur de rendu minimal (charge layout + vue)
│   └── Helper.php                   # Fonctions d'affichage (dates, extraits, icônes)
├── views/
│   ├── partials/
│   │   ├── header.php               # <head>, header, navigation
│   │   └── footer.php               # footer, scripts
│   └── accueil.php                  # Vue : liste des articles OU détail d'un article
└── assets/
    ├── css/style.css                # Design (identique à la version sans MVC)
    └── js/script.js                 # Menu burger (identique)
```

## Qui fait quoi ?

| Couche      | Rôle                                                                 | Fichiers                          |
|-------------|-----------------------------------------------------------------------|------------------------------------|
| **Modèle**  | Parle uniquement à la base de données, ne connaît rien du HTML       | `models/Article.php`, `models/Categorie.php` |
| **Vue**     | Affiche le HTML à partir des données reçues, ne fait aucune requête SQL | `views/*.php`                    |
| **Contrôleur** | Reçoit `$_GET`, appelle les modèles, choisit la vue et lui passe les données | `controllers/NewsController.php` |
| **Front controller** | Point d'entrée unique, aiguille la requête vers le contrôleur | `index.php`                       |

## Différences avec la version "sans MVC"

- `index.php` (sans MVC) mélangeait requêtes SQL, logique métier et HTML dans un
  seul fichier procédural.
- Ici, chaque responsabilité est isolée dans sa propre classe : `Article` et
  `Categorie` ne font que du SQL, `NewsController` ne fait que de la logique de
  routage, et les fichiers de `views/` ne font que de l'affichage.
- Le comportement (URLs, base de données, apparence) reste strictement identique ;
  seule l'organisation du code change.

## Installation

Identique à la version sans MVC :

```bash
mysql -u root -p < mglsi_news.sql
php -S localhost:8000
```

Puis ouvrez `http://localhost:8000`.
