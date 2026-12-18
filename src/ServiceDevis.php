<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class ServiceDevis
{
    public function __construct(private PDO $db)
    {
    }

    /** @return array{erreurs: array, lignes: array, detail: array, reservable: bool} */
    public function traiter(array $saisie, string $jour): array
    {
        $dispo = new Disponibilite($this->db);
        $bungalow = $dispo->trouverBungalow($saisie['id_bungalow']);

        if ($bungalow === null) {
            return $this->refus(["Ce bungalow n'existe pas."]);
        }

        $erreurs = (new ValidationDemande())->valider($saisie, $jour, $bungalow);
        if ($erreurs !== []) {
            return $this->refus($erreurs);
        }

        // R7 + R2 : seulement si la demande niveau 1 est valide.
        $nuits    = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
        $minimum  = Tarifs::nuitsMinimales($saisie['arrivee'], $saisie['depart']);
        $erreurs2 = [];

        if ($nuits < $minimum) {
            $erreurs2[] = "Séjour minimal non respecté : {$minimum} nuits minimum pour ces dates.";
        }

        if (!$dispo->estLibre(
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs2[] = 'Ce bungalow est déjà occupé sur ces dates.';
        }

        if ($erreurs2 !== []) {
            return $this->refus($erreurs2);
        }

        $devis = (new Devis($this->db))->calculer(
            (int) $bungalow['prix_base'],
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes'],
            $saisie['enfants'],
            $saisie['email'],
            $jour
        );

        $lignes = [
            ['Nombre de nuits', $devis['nuits'] . ' nuits'],
            ['Sous-total', $devis['sous_total']],
        ];

        if ($devis['remise'] > 0) {
            $lignes[] = [
                'Remise ' . $devis['remise_type']
                    . ' (' . $devis['remise_pourcentage'] . ' %)',
                $devis['remise'],
            ];
        } else {
            $lignes[] = ['Remise', 'aucune'];
        }

        $lignes[] = ['Net', $devis['net']];
        $lignes[] = ['Taxe de séjour (sur place)', $devis['taxe']];
        $lignes[] = ['Total', $devis['total']];
        $lignes[] = ['Acompte à verser', $devis['acompte']];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $devis['detail'],
            'reservable' => true,
        ];
    }

    private function refus(array $erreurs): array
    {
        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];
    }
}