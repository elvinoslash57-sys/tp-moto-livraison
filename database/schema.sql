DROP DATABASE IF EXISTS app;

CREATE DATABASE app
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE app;

-- 1. Motos
CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(50) NOT NULL UNIQUE,
    versement_minimum DECIMAL(12,2) NOT NULL,
    CHECK (versement_minimum >= 0)
) ENGINE=InnoDB;

-- 2. Livreurs
CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

-- 3. Trajets (distance connue à l'avance, selon dépôt et zone)
CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot VARCHAR(150) NOT NULL,
    zone VARCHAR(150) NOT NULL,
    distance_km DECIMAL(10,2) NOT NULL,
    UNIQUE (depot, zone),
    CHECK (distance_km > 0)
) ENGINE=InnoDB;

-- 4. Tournées
CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    trajet_id INT NOT NULL,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    carburant DECIMAL(12,2) NOT NULL,

    CHECK (recette >= 0),
    CHECK (carburant >= 0),
    CHECK (fin > debut),

    CONSTRAINT fk_tournee_moto
        FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur
        FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_trajet
        FOREIGN KEY (trajet_id) REFERENCES trajet(id)
) ENGINE=InnoDB;

-- 5. Pannes
CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,

    CHECK (date_fin >= date_debut),

    CONSTRAINT fk_panne_moto
        FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB;

-- 6. Historique des taux de salaire (jamais d'UPDATE : on ajoute une ligne)
CREATE TABLE taux_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_effet DATE NOT NULL UNIQUE,
    taux_haut DECIMAL(5,2) NOT NULL,
    taux_bas DECIMAL(5,2) NOT NULL,

    CHECK (taux_haut BETWEEN 0 AND 100),
    CHECK (taux_bas BETWEEN 0 AND 100)
) ENGINE=InnoDB;
