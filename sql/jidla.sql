--tabulka jídel

CREATE TABLE IF NOT EXISTS `Jidla` (
  `id`              INT(11)         NOT NULL AUTO_INCREMENT,
  `nazev`           VARCHAR(30)     NOT NULL,
  `typ`             VARCHAR(15),
  `popis`           VARCHAR(100)    DEFAULT NULL,
  `alergeny`        VARCHAR(50)     DEFAULT NULL,
  `img`             VARCHAR(100)    DEFAULT NULL,
  PRIMARY KEY (`id`),
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;