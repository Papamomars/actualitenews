<?php
/**
 * Fonctions utilitaires d'affichage, utilisées uniquement par les vues.
 */
class Helper
{
    /**
     * Génère un extrait du contenu d'un article.
     */
    public static function extrait(string $texte, int $longueur = 180): string
    {
        $texte = trim(strip_tags($texte));
        if (mb_strlen($texte) <= $longueur) {
            return $texte;
        }
        return mb_substr($texte, 0, $longueur) . '...';
    }

    /**
     * Formate une date au format français.
     */
    public static function formaterDate(string $date): string
    {
        $timestamp = strtotime($date);
        $mois = [
            1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
            5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
            9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
        ];
        $jour    = date('d', $timestamp);
        $moisNum = (int) date('n', $timestamp);
        $annee   = date('Y', $timestamp);
        $heure   = date('H:i', $timestamp);
        return "$jour {$mois[$moisNum]} $annee à $heure";
    }

    /**
     * Associe une icône à chaque catégorie (emoji, simple et sans dépendance).
     */
    public static function iconeCategorie(string $libelle): string
    {
        $icones = [
            'Sport'     => '⚽',
            'Santé'     => '🩺',
            'Education' => '🎓',
            'Politique' => '🏛️',
        ];
        return $icones[$libelle] ?? '📰';
    }
}
