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

        public function annuler(int $idReservation, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'erreur' => "Date d'annulation invalide."];
        }

        $enTransaction = false;

        try {
            // Verrou d'écriture dès le début : évite deux annulations simultanées.
            $this->db->exec('BEGIN IMMEDIATE');
            $enTransaction = true;

            $requete = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
            $requete->bindValue(':id', $idReservation, PDO::PARAM_INT);
            $requete->execute();
            $reservation = $requete->fetch();

            if ($reservation === false) {
                $this->db->exec('ROLLBACK');
                $enTransaction = false;
                return ['ok' => false, 'erreur' => "Réservation inconnue."];
            }

            if ($reservation['statut'] !== 'CONFIRMEE') {
                $this->db->exec('ROLLBACK');
                $enTransaction = false;
                return ['ok' => false, 'erreur' => "Cette réservation est déjà annulée."];
            }

            if ($dateAnnulation >= $reservation['depart']) {
                $this->db->exec('ROLLBACK');
                $enTransaction = false;
                return ['ok' => false, 'erreur' => "Séjour terminé : l'annulation n'est plus possible."];
            }

            $joursAvant  = Dates::ecartJours($dateAnnulation, (string) $reservation['arrivee']);
            $hauteSaison = Tarifs::estHauteSaison((string) $reservation['arrivee']);
            $pourcentage = $this->pourcentagePenalite($joursAvant, $hauteSaison);

            $net   = (int) $reservation['net'];
            $verse = (int) $reservation['verse'];

            $penalite      = $this->montantPenalite($net, $pourcentage);
            $remboursement = max(0, $verse - $penalite);
            $resteDu       = max(0, $penalite - $verse);

            // Suppression logique : la ligne reste, seules ces colonnes changent.
            $maj = $this->db->prepare(
                "UPDATE reservation
                 SET statut = 'ANNULEE',
                     penalite = :penalite,
                     remboursement = :remboursement,
                     annulee_le = :date_annulation
                 WHERE id = :id AND statut = 'CONFIRMEE'"
            );
            $maj->bindValue(':penalite', $penalite, PDO::PARAM_INT);
            $maj->bindValue(':remboursement', $remboursement, PDO::PARAM_INT);
            $maj->bindValue(':date_annulation', $dateAnnulation, PDO::PARAM_STR);
            $maj->bindValue(':id', $idReservation, PDO::PARAM_INT);
            $maj->execute();

            if ($maj->rowCount() !== 1) {
                $this->db->exec('ROLLBACK');
                $enTransaction = false;
                return ['ok' => false, 'erreur' => "Annulation impossible : la réservation a changé."];
            }

            $this->db->exec('COMMIT');
            $enTransaction = false;

            return [
                'ok' => true,
                'id' => $idReservation,
                'jours_avant' => $joursAvant,
                'haute_saison' => $hauteSaison,
                'pourcentage' => $pourcentage,
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'reste_du' => $resteDu,
            ];
        } catch (\Throwable $e) {
            if ($enTransaction) {
                try {
                    $this->db->exec('ROLLBACK');
                } catch (\Throwable) {
                    // transaction déjà fermée
                }
            }

            return ['ok' => false, 'erreur' => "Annulation impossible : " . $e->getMessage()];
        }
    }
}