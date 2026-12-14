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

-- základní data:
INSERT IGNORE INTO `Uzivatele` (`id`, `jmeno`, `heslo`, `email`, `velikost_porce`, `opravneni`, `prvni_prihlaseni`) VALUES
  (1, 'Jan Novák',        '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'novak@students.skola.cz', 3, 1, 0),  -- heslo123
  (2, 'Milena Slídilová', '$2y$10$zQbFVb1hM6EnXxB4ypvvku4QOj.p/6AmsAdxgn5tiezKZbzHRyzzS', 'slidilova@skola.cz',      3, 2, 0),  -- heslo123
  (3, 'Admin',            '$2y$10$V0d44cELaXI79P6zK9rCfuqiFC3Ir4iCO.Q2JlwJjvj9GTllUB8py', 'admin@skola.cz',          3, 3, 0),  -- admin
  (4, 'Super Admin',      '$2y$10$pcOQdUCx6h6r6pHfbJixy.H.rS5BJD/DOEA5oa6Db5wELq79r3s96', 'superadmin@skola.cz',     3, 4, 0);  -- superadmin
