<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    public function __construct(private PDO $db)
    {
    }

    public function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }

        return 0;
    }

    


}