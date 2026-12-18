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

      public function nombreSejoursTermines(string $email, string $aujourdhui): int
    {
        $requete = $this->db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :aujourdhui
               AND UPPER(TRIM(email)) = :email"
        );
        $requete->bindValue(':aujourdhui', $aujourdhui, PDO::PARAM_STR);
        $requete->bindValue(':email', strtoupper(trim($email)), PDO::PARAM_STR);
        $requete->execute();

        return (int) $requete->fetchColumn();
    }

    


}