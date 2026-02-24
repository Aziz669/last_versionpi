<?php

namespace App\Entity;

/**
 * Catégories de posts pour une salle de sport
 */
class Categorie
{
    public const OFFRE = 'Offre';
    public const PROGRAMME = 'Programme';
    public const ACTUALITE = 'Actualité';
    public const COURS = 'Cours';
    public const CONSEIL = 'Conseil';
    public const AUTRE = 'Autre';

    public static function getChoices(): array
    {
        return [
            'Offre' => self::OFFRE,
            'Programme' => self::PROGRAMME,
            'Actualité' => self::ACTUALITE,
            'Cours' => self::COURS,
            'Conseil' => self::CONSEIL,
            'Autre' => self::AUTRE,
        ];
    }

    public static function isValid(string $categorie): bool
    {
        return in_array($categorie, array_values(self::getChoices()));
    }
}
