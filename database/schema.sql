DROP TABLE IF EXISTS emprunts;
DROP TABLE IF EXISTS membres;
DROP TABLE IF EXISTS documents;

CREATE TABLE documents (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference      VARCHAR(20)  NOT NULL UNIQUE,
    type           ENUM('livre', 'livre_numerique', 'dvd', 'magazine') NOT NULL,
    titre          VARCHAR(255) NOT NULL,
    createur       VARCHAR(255) NOT NULL,
    isbn           VARCHAR(20)  NULL,
    duree_minutes  INT UNSIGNED NULL,
    numero         INT UNSIGNED NULL,
    statut         ENUM('disponible', 'emprunte') NOT NULL DEFAULT 'disponible',
    cree_le        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE membres (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_carte  VARCHAR(20)  NOT NULL UNIQUE,
    nom           VARCHAR(100) NOT NULL,
    email         VARCHAR(255) NOT NULL UNIQUE,
    cree_le       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE emprunts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_id INT UNSIGNED NOT NULL,
    membre_id INT UNSIGNED NOT NULL,
    emprunte_le DATE NOT NULL,
    retour_prevu_le DATE NOT NULL,
    rendu_le DATE NULL,
    en_cours_pour INT UNSIGNED AS (IF(rendu_le IS NULL, document_id, NULL)) VIRTUAL,
    UNIQUE KEY uniq_emprunt_en_cours (en_cours_pour),
    FOREIGN KEY (document_id) REFERENCES documents(id),
    FOREIGN KEY (membre_id) REFERENCES membres(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;