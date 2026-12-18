<?php

declare(strict_types=1);

namespace Bungalows;

final class ValidationDemande
{
    public function dateValide(string $date): bool
    {
        return Dates::lire($date) !== null;
    }


    // Remplit $nuits seulement si depart > arrivee.

    public function verifierDates(string $arrivee, string $depart, string $aujourdhui, ?int &$nuits): array
    {
        $nuits = null;

        if (!$this->dateValide($arrivee)) {
            return ["Date d'arrivee invalide (format AAAA-MM-JJ attendu)."];
        }
        if (!$this->dateValide($depart)) {
            return ["Date de depart invalide (format AAAA-MM-JJ attendu)."];
        }
        if (!$this->dateValide($aujourdhui)) {
            return ["Date du jour (simulation) invalide (format AAAA-MM-JJ attendu)."];
        }

        $erreurs = [];

        // '<' et pas '<=' : arriver le jour meme est autorise.
        if ($arrivee < $aujourdhui) {
            $erreurs[] = "L'arrivee ne peut pas etre dans le passe.";
        }

        if ($depart <= $arrivee) {
            $erreurs[] = "Le depart doit etre strictement apres l'arrivee.";
        } else {
            $nuits = Dates::ecartJours($arrivee, $depart);
        }

        return $erreurs;
    }

    public function verifierCapacite(int $adultes, int $enfants, int $capacite): array
    {

        $erreurs = [];
        $places = $adultes + intdiv($enfants + 1, 2); // 2 enfants = 1 place, 3 = 2 places

        if ($places > $capacite) {
            $erreurs[] = "Capacite depassée : {$places} place(s) demandée(s) pour {$capacite}.";
        }

        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        return $erreurs;
    }

    // Verifie la duree du sejour
    public function verifierDureeEtAdultes(?int $nuits): array
    {
        $erreurs = [];

        if ($nuits !== null && $nuits > 30) {
            // $nuits === null quand depart <= arrivee : pas de refus "duree" dans ce cas.
            $erreurs[] = "Le sejour ne peut pas depasser 30 nuits.";
        }

        return $erreurs;
    }

    // Lit un entier depuis la saisie ; 0 si absent ou non entier. 
    private function entier(array $saisie, string $cle): int
    {
        $v = $saisie[$cle] ?? 0;
        if (is_int($v)) {
            return $v;
        }
        if (is_string($v) && preg_match('/^-?\d+$/', trim($v))) {
            return (int) trim($v);
        }
        return 0; 
    }

    public function valider(array $saisie, string $aujourdhui, array $bungalow): array
    {
        $arrivee = (string) ($saisie['arrivee'] ?? '');
        $depart  = (string) ($saisie['depart'] ?? '');
        $adultes = $this->entier($saisie, 'adultes');
        $enfants = $this->entier($saisie, 'enfants');

        if (!$this->dateValide($arrivee) || !$this->dateValide($depart) || !$this->dateValide($aujourdhui)) {
            $nuits = null;
            return $this->verifierDates($arrivee, $depart, $aujourdhui, $nuits);
        }

        $nuits = null;
        $erreurs = $this->verifierDates($arrivee, $depart, $aujourdhui, $nuits);

        return array_merge(
            $erreurs,
            $this->verifierDureeEtAdultes($nuits),
            $this->verifierCapacite($adultes, $enfants, (int) ($bungalow['capacite'] ?? 0))
        );
    }
}
