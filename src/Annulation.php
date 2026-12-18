<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public function __construct(private PDO $db)
    {
    }
    
    public function pourcentagePenalite(int $joursAvant, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            if ($joursAvant >= 28) {
                return 0;
            }
            if ($joursAvant >= 14) {
                return 30;
            }
            if ($joursAvant >= 4) {
                return 70;
            }
            return 100; // 0 à 3, ou négatif
        }

        if ($joursAvant >= 14) {
            return 0;
        }
        if ($joursAvant >= 7) {
            return 30;
        }
        if ($joursAvant >= 2) {
            return 70;
        }
        return 100; // 0 ou 1, ou négatif
    }

    public function montantPenalite(int $net, int $pourcentage): int
    {
        return intdiv($net * $pourcentage + 50, 100);
    }
}