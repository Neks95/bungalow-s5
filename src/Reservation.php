<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;
use Bungalows\Disponibilite;
use Bungalows\Devis;


final class Reservation
{
    public function __construct(private PDO $db)
    {
    }

    public function reserver(array $saisie, string $jour): array
    {
        $enTransaction = false;

        try {
            $this->db->exec('BEGIN IMMEDIATE'); 
            $enTransaction = true;

            $resultat = $this->reserverSousVerrou($saisie, $jour);

            if (!$resultat['ok']) {
                $this->db->exec('ROLLBACK');
                $enTransaction = false;
                return $resultat;
            }

            $this->db->exec('COMMIT');
            $enTransaction = false;
            return $resultat;
        } catch (Throwable $e) {
            if ($enTransaction) {
                try {
                    $this->db->exec('ROLLBACK');
                } catch (Throwable) {
                }
            }

            return [
                'ok' => false,
                'erreurs' => ['Réservation impossible : ' . $e->getMessage()],
                'id' => null,
                'devis' => null,
            ];
        }
    }

   
}