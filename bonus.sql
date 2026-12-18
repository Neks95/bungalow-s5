
CREATE TRIGGER IF NOT EXISTS empecher_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
  AND EXISTS (
    SELECT 1
    FROM reservation r
    WHERE r.id_bungalow = NEW.id_bungalow
      AND r.statut = 'CONFIRMEE'
      AND r.arrivee < NEW.depart
      AND r.depart > NEW.arrivee
  )
BEGIN
  SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

INSERT INTO reservation
  (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
   statut, net, taxe, verse, cree_le)
VALUES
  (1, 'Client 1', 'client1@exemple.mg', '2027-04-10', '2027-04-13', 2, 0,
   'CONFIRMEE', 360000, 6000, 108000, '2026-12-18');

INSERT INTO reservation
  (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
   statut, net, taxe, verse, cree_le)
VALUES
  (1, 'Client 2', 'client2@exemple.mg', '2027-04-12', '2027-04-15', 2, 0,
   'CONFIRMEE', 360000, 6000, 108000, '2026-12-18');

SELECT COUNT(*) AS reservations_sur_le_creneau
FROM reservation
WHERE id_bungalow = 1
  AND statut = 'CONFIRMEE'
  AND arrivee < '2027-04-15'
  AND depart > '2027-04-12';