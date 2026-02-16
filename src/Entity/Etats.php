<?php

namespace App\Entity;

/**
 * Classe utilitaire pour gérer les états des posts et commentaires
 */
class Etats
{
    public const ACTIF = 'Actif';
    public const MODERE = 'Modéré';
    public const FERME = 'Fermé';
    public const SUPPRIME = 'Supprimé';

    public static function getChoices(): array
    {
        return [
            'Actif' => self::ACTIF,
            'Modéré' => self::MODERE,
            'Fermé' => self::FERME,
            'Supprimé' => self::SUPPRIME,
        ];
    }

    public static function isValid(string $statut): bool
    {
        return in_array($statut, [self::ACTIF, self::MODERE, self::FERME, self::SUPPRIME]);
    }
}
