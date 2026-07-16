# Actualités Polytechniciennes

Site d'actualités avec onglets (Accueil, Sport, Santé, Éducation, Politique), en HTML / CSS / JavaScript / PHP / MySQL.

## Structure du projet

```
mglsi_news/
├── index.php                 # Page unique : gère l'accueil, les onglets et le détail d'un article
├── mglsi_news.sql             # Script de création de la base de données
├── includes/
│   ├── db.php                 # Connexion PDO à MySQL
│   └── functions.php          # Fonctions (récupération des articles/catégories, formatage)
└── assets/
    ├── css/style.css          # Design du site
    └── js/script.js           # Menu mobile (burger)
```

## Installation

### 1. Créer la base de données

Importer le script SQL fourni :

```bash
mysql -u root -p < mglsi_news.sql
```

Ce script crée :
- la base `mglsi_news`
- les tables `Categorie` et `Article` (avec clé étrangère)
- 4 catégories : Sport, Santé, Education, Politique
- 5 articles de démonstration
- l'utilisateur `mglsi_user` (mot de passe `passer`) avec tous les privilèges sur la base

### 2. Configurer la connexion (si besoin)

Le fichier `includes/db.php` est déjà pré-rempli avec les identifiants du script SQL :

```php
$host   = 'localhost';
$dbname = 'mglsi_news';
$user   = 'mglsi_user';
$pass   = 'passer';
```

Modifiez ces valeurs si votre configuration MySQL diffère.

### 3. Lancer le site

Placez le dossier `mglsi_news/` dans le répertoire servi par votre serveur PHP (ex: `htdocs` pour XAMPP, `www` pour WAMP, ou via le serveur intégré) :

```bash
php -S localhost:8000
```

Puis ouvrez : `http://localhost:8000`

## Fonctionnement

- **Accueil** (`index.php?onglet=accueil`) : affiche tous les articles, toutes catégories confondues, triés du plus récent au plus ancien.
- **Sport / Santé / Education / Politique** : affichent uniquement les articles de la catégorie correspondante, en interrogeant dynamiquement la table `Categorie` (aucune catégorie n'est codée en dur — si vous ajoutez une catégorie en base, un onglet apparaît automatiquement).
- Cliquer sur un article ouvre sa page de détail complète (`index.php?onglet=...&article=ID`).
- Le site est responsive : le menu se transforme en menu "burger" sur mobile.

## Sécurité

- Connexion via PDO avec requêtes préparées (protection contre les injections SQL).
- Toutes les sorties utilisateur sont échappées avec `htmlspecialchars()`.
