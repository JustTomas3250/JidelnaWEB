-- Tabulka menu: které jídlo se který den vaří

CREATE TABLE IF NOT EXISTS `Menu` (
  `datum`     DATE     NOT NULL,
  `jidlo_id`  INT(11)  NOT NULL,
  PRIMARY KEY (`datum`, `jidlo_id`),
  CONSTRAINT `fk_jidlo` FOREIGN KEY (`jidlo_id`) REFERENCES `Jidla` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
