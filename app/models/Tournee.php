<?php
namespace App\Models;

class Tournee {
    private static function db(): \PDO { return \Flight::get('db'); }

    public static function creer(int $motoId, int $livreurId, int $trajetId,
                                 string $debut, string $fin, float $recette, float $carburant): void {
        $st = self::db()->prepare(
            "INSERT INTO tournee (moto_id, livreur_id, trajet_id, debut, fin, recette, carburant)
             VALUES (:m, :l, :t, :debut, :fin, :recette, :carburant)");
        $st->execute([':m' => $motoId, ':l' => $livreurId, ':t' => $trajetId,
                      ':debut' => $debut, ':fin' => $fin,
                      ':recette' => $recette, ':carburant' => $carburant]);
    }

    // Demande 1
    public static function parJour(): array {
        return self::db()->query(
            "SELECT date(t.debut) AS date_jour, m.immatriculation, l.nom AS livreur,
                    SUM(tr.distance_km * 2) AS km_effectues,
                    SUM(t.recette) AS recette, SUM(t.carburant) AS carburant
             FROM tournee t
             JOIN moto m ON m.id = t.moto_id
             JOIN livreur l ON l.id = t.livreur_id
             JOIN trajet tr ON tr.id = t.trajet_id
             GROUP BY date(t.debut), t.moto_id, t.livreur_id
             ORDER BY date_jour, m.immatriculation")->fetchAll();
    }

    // Demande 2
    public static function beneficeParMoto(): array {
        return self::db()->query(
            "SELECT m.immatriculation, SUM(t.recette - t.carburant) AS benefice
             FROM tournee t JOIN moto m ON m.id = t.moto_id
             GROUP BY m.id ORDER BY benefice DESC")->fetchAll();
    }

    // Demande 3
    public static function beneficeParJour(): array {
        return self::db()->query(
            "SELECT date(debut) AS date_jour, SUM(recette - carburant) AS benefice
             FROM tournee GROUP BY date(debut) ORDER BY date_jour")->fetchAll();
    }

    // Demande 4
    public static function plusRentablesParJour(): array {
        return self::db()->query(
            "SELECT date_jour, tournee_id, immatriculation, livreur, benefice FROM (
               SELECT date(t.debut) AS date_jour, t.id AS tournee_id, m.immatriculation, l.nom AS livreur,
                      t.recette - t.carburant AS benefice,
                      RANK() OVER (PARTITION BY date(t.debut) ORDER BY t.recette - t.carburant DESC) AS rang
               FROM tournee t
               JOIN moto m ON m.id = t.moto_id
               JOIN livreur l ON l.id = t.livreur_id
             ) classement WHERE rang = 1 ORDER BY date_jour")->fetchAll();
    }
}
