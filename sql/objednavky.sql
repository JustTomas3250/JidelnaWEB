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

-- demonstrační data: strávníci si objednávají ze zhruba 70 % dnů v menu, nejvýš 2 týdny dopředu;
-- které jídlo a který den je dané výpočtem z id uživatele a data, takže skript dává vždy stejný výsledek
INSERT IGNORE INTO `Objednavky` (`uzivatel_id`, `datum`, `jidlo_id`)
SELECT u.id, m.datum, m.jidlo_id
FROM `Uzivatele` u
JOIN (
  SELECT datum, jidlo_id, ROW_NUMBER() OVER (PARTITION BY datum ORDER BY jidlo_id) - 1 AS poradi
  FROM `Menu`
) m ON m.poradi = (u.id + DAYOFYEAR(m.datum)) % 3
WHERE u.opravneni = 1
  AND m.datum <= CURDATE() + INTERVAL 14 DAY
  AND (u.id * 7 + DAYOFYEAR(m.datum) * 3) % 10 < 7;

-- obědy z minulých dnů jsou vyzvednuté
UPDATE `Objednavky` SET `vyzvednuto` = TRUE WHERE `datum` < CURDATE();
