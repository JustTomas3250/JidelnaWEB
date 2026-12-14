-- Tabulka uživatelů

CREATE TABLE IF NOT EXISTS `Uzivatele` (
  `id`             INT(11)       NOT NULL AUTO_INCREMENT,
  `jmeno`          VARCHAR(100)  NOT NULL,
  `heslo`          VARCHAR(255)  NOT NULL,
  `email`          VARCHAR(255)  NOT NULL,
  `velikost_porce` TINYINT(1)    NOT NULL DEFAULT 3,
  `opravneni`      INT(11)       NOT NULL DEFAULT 1,
  `prvni_prihlaseni` TINYINT(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_uzivatele_email` (`email`),
  CONSTRAINT `chk_uzivatele_porce` CHECK (`velikost_porce` BETWEEN 1 AND 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;