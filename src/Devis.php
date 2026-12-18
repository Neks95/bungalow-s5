<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    public function __construct(private PDO $db)
    {
    }


     public function calculer(
        int $prixBase,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        string $email,
        string $aujourdhui
    ): array {
        $detail = Tarifs::detailNuits($arrivee, $depart, $prixBase);
        $nuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));
        $nuitsListe = array_column($detail, 0);

        $pctLongueDuree = $this->pourcentageLongueDuree($nuits);
        $pctFidelite = $this->pourcentageFidelite($email, $aujourdhui, $nuitsListe);
        [$type, $pourcentage] = $this->choisirRemise($pctLongueDuree, $pctFidelite);

        $remise = $this->montantRemise($sousTotal, $pourcentage);
        $net = $sousTotal - $remise;
        $taxe = $this->taxeSejour($adultes, $nuits);
        $total = $net + $taxe;
        $acompte = $this->acompte($net, $arrivee, $aujourdhui);

        return [
            'nuits' => $nuits,
            'sous_total' => $sousTotal,
            'remise_type' => $type,
            'remise_pourcentage' => $pourcentage,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'detail' => $detail,
        ];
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

     public function pourcentageFidelite(string $email, string $aujourdhui, array $nuits): int
    {
        foreach ($nuits as $nuit) {
            if (Tarifs::estHauteSaison($nuit)) {
                return 0;
            }
        }

        $termines = $this->nombreSejoursTermines($email, $aujourdhui);
        if ($termines >= 5) {
            return 8;
        }
        if ($termines >= 2) {
            return 5;
        }

        return 0;
    }

     public function choisirRemise(int $pctLongueDuree, int $pctFidelite): array
    {
        if ($pctLongueDuree <= 0 && $pctFidelite <= 0) {
            return ['aucune', 0];
        }
        if ($pctLongueDuree >= $pctFidelite) {
            return ['longue durée', $pctLongueDuree];
        }

        return ['fidélité', $pctFidelite];
    }

     public function montantRemise(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    public function taxeSejour(int $adultes, int $nuits): int
    {
        return 2000 * $adultes * min($nuits, 7);
    }
    
    public function acompte(int $net, string $arrivee, string $aujourdhui): int
    {
        if (Dates::ecartJours($aujourdhui, $arrivee) < 7) {
            return $net;
        }

        $montant = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($montant, $net);
    }


}