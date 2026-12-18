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

    public function verifierDates(string $arrivee,string $depart,string $aujourdhui,?int &$nuits): array {$nuits = null;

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

    /** Interface commune : même signature que celle convenue avec ton binôme. */
    public function valider(array $saisie, string $aujourdhui, array $bungalow): array
    {
        $arrivee = (string) ($saisie['arrivee'] ?? '');
        $depart  = (string) ($saisie['depart'] ?? '');

        $nuits = null;
        return $this->verifierDates($arrivee, $depart, $aujourdhui, $nuits);
        // R3/R4 (A2) viendront s'ajouter ici ensuite.
        // $bungalow est volontairement inutilisé pour l'instant.
    }
}