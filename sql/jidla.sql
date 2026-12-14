-- Tabulka jídel (img = název souboru v src/public/data/jidla/)

CREATE TABLE IF NOT EXISTS `Jidla` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `nazev`     VARCHAR(50)  NOT NULL,
  `typ`       VARCHAR(15)  NOT NULL,
  `popis`     VARCHAR(255) DEFAULT NULL,
  `alergeny`  VARCHAR(50)  DEFAULT NULL,
  `img`       VARCHAR(100) DEFAULT NULL,
  `cena`      INT(11)      DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
