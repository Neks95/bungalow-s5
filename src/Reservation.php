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

     public function reserverSousVerrou(array $saisie, string $jour): array
    {
        $dispo = new Disponibilite($this->db);
        $idBungalow = (int) ($saisie['id_bungalow'] ?? 0);
        $bungalow = $dispo->trouverBungalow($idBungalow);

        if ($bungalow === null) {
            return $this->refus(["Ce bungalow n'existe pas."]);
        }

        $erreurs = (new ValidationDemande())->valider($saisie, $jour, $bungalow);
        if ($erreurs !== []) {
            return $this->refus($erreurs);
        }

        $arrivee = (string) $saisie['arrivee'];
        $depart  = (string) $saisie['depart'];

        $nuits    = Dates::ecartJours($arrivee, $depart);
        $minimum  = Tarifs::nuitsMinimales($arrivee, $depart);
        $erreurs2 = [];

        if ($nuits < $minimum) {
            $erreurs2[] = "Séjour minimal non respecté : {$minimum} nuits minimum pour ces dates.";
        }

        if (!$dispo->estLibre($idBungalow, $arrivee, $depart)) {
            $erreurs2[] = 'Ce bungalow est déjà occupé sur ces dates.';
        }

        if ($erreurs2 !== []) {
            return $this->refus($erreurs2);
        }

        $adultes = (int) $saisie['adultes'];
        $enfants = (int) $saisie['enfants'];
        $email   = (string) ($saisie['email'] ?? '');

        $devis = (new Devis($this->db))->calculer(
            (int) $bungalow['prix_base'],
            $arrivee,
            $depart,
            $adultes,
            $enfants,
            $email,
            $jour
        );

        $requete = $this->db->prepare(
            "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                 statut, net, taxe, verse, cree_le)
             VALUES
                (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                 'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
        );
        $requete->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':nom_client', (string) ($saisie['nom_client'] ?? ''), PDO::PARAM_STR);
        $requete->bindValue(':email', $email, PDO::PARAM_STR);
        $requete->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':depart', $depart, PDO::PARAM_STR);
        $requete->bindValue(':adultes', $adultes, PDO::PARAM_INT);
        $requete->bindValue(':enfants', $enfants, PDO::PARAM_INT);
        $requete->bindValue(':net', $devis['net'], PDO::PARAM_INT);
        $requete->bindValue(':taxe', $devis['taxe'], PDO::PARAM_INT);
        $requete->bindValue(':verse', $devis['acompte'], PDO::PARAM_INT);
        $requete->bindValue(':cree_le', $jour, PDO::PARAM_STR);
        $requete->execute();

        return [
            'ok' => true,
            'erreurs' => [],
            'id' => (int) $this->db->lastInsertId(),
            'devis' => $devis,
        ];
    }

    private function refus(array $erreurs): array
    {
        return ['ok' => false, 'erreurs' => $erreurs, 'id' => null, 'devis' => null];
    }

   
}