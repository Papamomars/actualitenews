<?php
/**
 * Connexion à la base de données mglsi_news via PDO.
 * Pattern Singleton : une seule instance de connexion pour toute l'application.
 */
class Database
{
    private static ?PDO $instance = null;

    private string $host   = 'localhost';
    private string $dbname = 'mglsi_news';
    private string $user   = 'mglsi_user';
    private string $pass   = 'passer';

    // Constructeur privé : on empêche l'instanciation directe (new Database())
    private function __construct()
    {
    }

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = new self();
            try {
                self::$instance = new PDO(
                    "mysql:host={$config->host};dbname={$config->dbname};charset=utf8mb4",
                    $config->user,
                    $config->pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
