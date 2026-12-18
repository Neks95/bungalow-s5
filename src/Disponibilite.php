<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Disponibilité d'un bungalow sur un intervalle [arrivee, depart[.
 * Seules les réservations CONFIRMEE comptent ; les fermetures bloquent comme
 * des réservations. Les dates sont supposées déjà validées par l'appelant.
 */
final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Vrai si le bungalow existe et si aucune réservation CONFIRMEE ni fermeture
     * ne chevauche le séjour. $ignorerReservation sert à modifier un séjour existant.
     */
    public function estLibre(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        if (!$this->bungalowExiste($idBungalow)) {
            return false;
        }

        return $this->compterConflits($idBungalow, $arrivee, $depart, $ignorerReservation) === 0;
    }

    /**
     * Compte en une seule requête les réservations confirmées et les fermetures
     * qui partagent au moins une nuit avec [arrivee, depart[.
     */
    public function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): int {
        // Un identifiant vaut toujours >= 1 : ignorer = 0 n'exclut aucune ligne.
        $ignorer = $ignorerReservation ?? 0;

        $sql = <<<'SQL'
            SELECT COUNT(*) AS nb_conflits
            FROM (
                SELECT r.id
                FROM reservation r
                WHERE r.id_bungalow = :id_reservation
                  AND r.statut = 'CONFIRMEE'
                  AND r.arrivee < :depart_reservation
                  AND r.depart > :arrivee_reservation
                  AND r.id <> :ignorer
                UNION ALL
                SELECT f.id
                FROM fermeture f
                WHERE f.id_bungalow = :id_fermeture
                  AND f.debut < :depart_fermeture
                  AND f.fin > :arrivee_fermeture
            ) AS conflits
        SQL;

        $requete = $this->db->prepare($sql);
        $requete->bindValue(':id_reservation', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_reservation', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_reservation', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':ignorer', $ignorer, PDO::PARAM_INT);
        $requete->bindValue(':id_fermeture', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_fermeture', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_fermeture', $arrivee, PDO::PARAM_STR);
        $requete->execute();
        return (int) $requete->fetchColumn();
    }

    public function bungalowExiste(int $idBungalow): bool
    {
        $requete = $this->db->prepare('SELECT COUNT(*) FROM bungalow WHERE id = :id');
        $requete->execute([':id' => $idBungalow]);

        return (int) $requete->fetchColumn() > 0;
    }

    /** Retourne le bungalow (id, nom, capacite, prix_base) ou null s'il n'existe pas. */
    public function trouverBungalow(int $idBungalow): ?array
    {
        $requete = $this->db->prepare(
            'SELECT id, nom, capacite, prix_base FROM bungalow WHERE id = :id'
        );
        $requete->execute([':id' => $idBungalow]);
        $bungalow = $requete->fetch();

        return $bungalow === false ? null : $bungalow;
    }
}