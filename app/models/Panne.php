<?php
namespace App\Models;

class Panne {
    private static function db(): \PDO { return \Flight::get('db'); }

    public static function creer(int $motoId, string $debut, string $fin): void {
        $st = self::db()->prepare("INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (:m, :d, :f)");
        $st->execute([':m' => $motoId, ':d' => $debut, ':f' => $fin]);
    }

    // Demande 5
    public static function motosDisponibles(string $date): array {
        $st = self::db()->prepare(
            "SELECT * FROM moto m
             WHERE NOT EXISTS (SELECT 1 FROM panne p
                               WHERE p.moto_id = m.id AND :d BETWEEN p.date_debut AND p.date_fin)
             ORDER BY m.immatriculation");
        $st->execute([':d' => $date]);
        return $st->fetchAll();
    }

    // Demande 6 : $mois au format YYYY-MM
    public static function tauxMensuel(string $mois): array {
        $debut = $mois . '-01';
        $fin   = date('Y-m-t', strtotime($debut));
        $jours = "GREATEST(0, DATEDIFF(LEAST(p.date_fin, CAST(:fin%d AS DATE)),
                                       GREATEST(p.date_debut, CAST(:debut%d AS DATE))) + 1)";
        $st = self::db()->prepare(
            "SELECT m.immatriculation,
                    COALESCE(SUM(" . sprintf($jours, 1, 1) . "), 0) AS jours_panne,
                    ROUND(COALESCE(SUM(" . sprintf($jours, 2, 2) . "), 0) * 100.0 / 25, 2) AS taux_panne_pct
             FROM moto m LEFT JOIN panne p ON p.moto_id = m.id
             GROUP BY m.id, m.immatriculation ORDER BY m.immatriculation");
        $st->execute([':debut1' => $debut, ':fin1' => $fin, ':debut2' => $debut, ':fin2' => $fin]);
        return $st->fetchAll();
    }
}
