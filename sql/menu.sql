-- Tabulka menu: které jídlo se který den vaří

CREATE TABLE IF NOT EXISTS `Menu` (
  `datum`     DATE     NOT NULL,
  `jidlo_id`  INT(11)  NOT NULL,
  PRIMARY KEY (`datum`, `jidlo_id`),
  CONSTRAINT `fk_jidlo` FOREIGN KEY (`jidlo_id`) REFERENCES `Jidla` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- základní data: menu na tento a příští týden
SET @po = CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY;  -- pondělí tohoto týdne

INSERT IGNORE INTO `Menu` (`datum`, `jidlo_id`) VALUES
  (@po,                     2), (@po,                    10), (@po,                     7),
  (@po + INTERVAL  1 DAY,   5), (@po + INTERVAL  1 DAY,  17), (@po + INTERVAL  1 DAY,  23),
  (@po + INTERVAL  2 DAY,  13), (@po + INTERVAL  2 DAY,  25), (@po + INTERVAL  2 DAY,   9),
  (@po + INTERVAL  3 DAY,  14), (@po + INTERVAL  3 DAY,   4), (@po + INTERVAL  3 DAY,  11),
  (@po + INTERVAL  4 DAY,   3), (@po + INTERVAL  4 DAY,  16), (@po + INTERVAL  4 DAY,  22),
  (@po + INTERVAL  7 DAY,   8), (@po + INTERVAL  7 DAY,  19), (@po + INTERVAL  7 DAY,   7),
  (@po + INTERVAL  8 DAY,   6), (@po + INTERVAL  8 DAY,  24), (@po + INTERVAL  8 DAY,  12),
  (@po + INTERVAL  9 DAY,  21), (@po + INTERVAL  9 DAY,  17), (@po + INTERVAL  9 DAY,  23),
  (@po + INTERVAL 10 DAY,  15), (@po + INTERVAL 10 DAY,  10), (@po + INTERVAL 10 DAY,  26),
  (@po + INTERVAL 11 DAY,  27), (@po + INTERVAL 11 DAY,   4), (@po + INTERVAL 11 DAY,   9);
