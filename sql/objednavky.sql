-- Tabulka objednávek: kdo si který den objednal které jídlo z menu.
-- Spojuje tabulky Uzivatele a Menu.

USE jidelnadb;

CREATE TABLE IF NOT EXISTS `Objednavky` (
  `id`           INT(11)     NOT NULL AUTO_INCREMENT,
  `uzivatel_id`  INT(11)     NOT NULL,
  `datum`        DATE        NOT NULL,
  `jidlo_id`     INT(11)     NOT NULL,
  `vyzvednuto`   BOOLEAN     NOT NULL DEFAULT FALSE,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_objednavky_uzivatel_den` (`uzivatel_id`, `datum`),
  CONSTRAINT `fk_objednavky_uzivatel`
    FOREIGN KEY (`uzivatel_id`) REFERENCES `Uzivatele` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_objednavky_menu`
    FOREIGN KEY (`datum`, `jidlo_id`) REFERENCES `Menu` (`datum`, `jidlo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
