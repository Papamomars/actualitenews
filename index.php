<?php
/**
 * Front Controller
 * Point d'entrée unique de l'application. Ne contient ni HTML ni requête SQL :
 * il initialise la connexion, instancie le contrôleur et lui délègue la requête.
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/NewsController.php';

$pdo = Database::getConnection();

$controller = new NewsController($pdo);
$controller->index();
