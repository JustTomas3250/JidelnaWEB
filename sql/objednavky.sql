-- Tabulka objednávek: kdo si který den objednal které jídlo z menu.
-- Spojuje tabulky Uzivatele a Menu.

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

-- základní data: objednávky strávníka Jana Nováka (id 1)
SET @po = CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY;  -- pondělí tohoto týdne

INSERT IGNORE INTO `Objednavky` (`uzivatel_id`, `datum`, `jidlo_id`) VALUES
  (1, @po,                    2),
  (1, @po + INTERVAL 1 DAY,  17),
  (1, @po + INTERVAL 2 DAY,  13),
  (1, @po + INTERVAL 3 DAY,  14),
  (1, @po + INTERVAL 7 DAY,   8),
  (1, @po + INTERVAL 8 DAY,  24);

-- obědy z minulých dnů jsou vyzvednuté
UPDATE `Objednavky` SET `vyzvednuto` = TRUE WHERE `datum` < CURDATE();
