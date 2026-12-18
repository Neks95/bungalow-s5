<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarifs
{
    public static function coefficientSaison(string $nuit): int
    {
        $md = substr($nuit, 5, 5); // 'MM-JJ'

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }

        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }

        return 100;
    }

    //verifie si on est en saison haute
    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === 150;
    }

    public static function estWeekEnd(string $nuit): bool
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            return false;
        }

        // format('N') : 1 = lundi … 5 = vendredi, 6 = samedi, 7 = dimanche
        $jour = (int) $date->format('N');
        return $jour === 5 || $jour === 6;
    }

    //: base × saison % × week-end % / 10 000, arrondi 0,5 vers le haut.
    public static function prixNuit(string $nuit, int $prixBase): int
    {
        $coefSaison  = self::coefficientSaison($nuit);
        $coefWeekEnd = self::estWeekEnd($nuit) ? 120 : 100;

        return intdiv($prixBase * $coefSaison * $coefWeekEnd + 5000, 10000);
    }

    
    public static function nuitsMinimales(string $arrivee, string $depart): int
    {
        $haute = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5, 5);

            if ($md >= '12-24' || $md <= '01-01') {
                return 5; 
            }

            if (self::estHauteSaison($nuit)) {
                $haute = true;
            }
        }

        return $haute ? 3 : 1;
    }

    //liste des nuits avec le prix de chaque nuit
    public static function detailNuits(string $arrivee, string $depart, int $prixBase): array
    {
        $detail = [];

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($nuit, $prixBase)];
        }

        return $detail;
    }
}