<?php
namespace App\Models;

class Salaire {
    // Requête 7
    public static function parJour(): array {
        return \Flight::get('db')->query(
            "WITH versement AS (
               SELECT date(debut) AS date_jour, livreur_id, moto_id, SUM(recette) AS verse
               FROM tournee GROUP BY date(debut), livreur_id, moto_id)
             SELECT v.date_jour, l.nom, m.immatriculation, v.verse, m.versement_minimum,
                    CASE WHEN v.verse >= m.versement_minimum THEN ts.taux_haut ELSE ts.taux_bas END AS taux,
                    v.verse * (CASE WHEN v.verse >= m.versement_minimum
                                    THEN ts.taux_haut ELSE ts.taux_bas END) / 100.0 AS salaire
             FROM versement v
             JOIN livreur l ON l.id = v.livreur_id
             JOIN moto m ON m.id = v.moto_id
             JOIN taux_salaire ts ON ts.id = (
                 SELECT id FROM taux_salaire WHERE date_effet <= v.date_jour
                 ORDER BY date_effet DESC LIMIT 1)
             ORDER BY v.date_jour, l.nom")->fetchAll();
    }
}
