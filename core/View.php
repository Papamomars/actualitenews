<?php
/**
 * Classe View
 * Se charge uniquement de l'affichage : elle prend des données (préparées par le
 * contrôleur) et les injecte dans un fichier de vue, lui-même entouré du layout commun
 * (header + navigation + footer).
 */
class View
{
    /**
     * @param string $view Nom du fichier de vue (sans extension) dans views/
     * @param array  $data Données à rendre disponibles dans la vue
     */
    public static function render(string $view, array $data = []): void
    {
        // Rend chaque clé du tableau $data disponible comme variable (ex: $articles, $onglet...)
        extract($data);

        require __DIR__ . '/../views/partials/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/partials/footer.php';
    }
}
