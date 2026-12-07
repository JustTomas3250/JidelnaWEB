-- Tabulka uživatelů

CREATE TABLE IF NOT EXISTS `Uzivatele` (
  `id`             INT(11)       NOT NULL AUTO_INCREMENT,
  `jmeno`          VARCHAR(100)  NOT NULL,
  `heslo`          VARCHAR(255)  NOT NULL COMMENT 'hash hesla (password_hash / bcrypt)',
  `email`          VARCHAR(255)  NOT NULL COMMENT 'školní e-mail, např. prijmeni@students.skola.cz',
  `velikost_porce` TINYINT(1)    NOT NULL DEFAULT 3 COMMENT 'věková kategorie strávníka: 1 = 7–10 let, 2 = 11–14 let, 3 = 15+ let',
  `stav_konta`     DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'zůstatek na kontě v Kč',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_uzivatele_email` (`email`),
  CONSTRAINT `chk_uzivatele_porce` CHECK (`velikost_porce` BETWEEN 1 AND 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- Testovací uživatel: novak@students.skola.cz / heslo123
INSERT IGNORE INTO `Uzivatele` (`jmeno`, `heslo`, `email`, `velikost_porce`, `stav_konta`) VALUES
  ('Jan Novák', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'novak@students.skola.cz', 3, 250.00);
