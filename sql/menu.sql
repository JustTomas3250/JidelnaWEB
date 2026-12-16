-- Tabulka menu: které jídlo se který den vaří

CREATE TABLE IF NOT EXISTS `Menu` (
  `datum`     DATE     NOT NULL,
  `jidlo_id`  INT(11)  NOT NULL,
  PRIMARY KEY (`datum`, `jidlo_id`),
  CONSTRAINT `fk_jidlo` FOREIGN KEY (`jidlo_id`) REFERENCES `Jidla` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- základní data: menu od minulého týdne do 5 týdnů dopředu (po–pá, 3 jídla denně), data se počítají od dneška
SET @od = CURDATE() - INTERVAL WEEKDAY(CURDATE()) + 7 DAY;  -- pondělí minulého týdne

-- seq_0_to_N jsou vestavěné tabulky MariaDB s čísly 0…N; jídla 2–28 jsou z jidla.sql, posun o 9 dává 3 různá jídla na den
INSERT IGNORE INTO `Menu` (`datum`, `jidlo_id`)
SELECT @od + INTERVAL d.seq DAY, 2 + (d.seq * 4 + k.seq * 9) % 27
FROM seq_0_to_41 d, seq_0_to_2 k
WHERE WEEKDAY(@od + INTERVAL d.seq DAY) < 5
  AND NOT EXISTS (SELECT 1 FROM `Menu` x WHERE x.datum = @od + INTERVAL d.seq DAY);  -- dny, které už menu mají, nechat
