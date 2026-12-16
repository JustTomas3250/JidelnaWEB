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

-- demonstrační data: dalších 38 uživatelů (35 strávníků, 2 kuchaři, 1 admin), všichni mají heslo heslo123
INSERT IGNORE INTO `Uzivatele` (`jmeno`, `heslo`, `email`, `velikost_porce`, `opravneni`, `prvni_prihlaseni`) VALUES
  ('Ondřej Buben', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'buben@students.skola.cz', 3, 1, 0),
  ('Petr Pavel', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'pavel@students.skola.cz', 3, 1, 0),
  ('Filip Suk', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'suk@students.skola.cz', 2, 1, 0),
  ('Eliška Bezručová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'bezrucova@students.skola.cz', 2, 1, 0),
  ('Michaela Nová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'nova@students.skola.cz', 1, 1, 0),
  ('Tereza Dvořáková', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'dvorakova@students.skola.cz', 3, 1, 0),
  ('Jakub Černý', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'cerny@students.skola.cz', 2, 1, 0),
  ('Lucie Procházková', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'prochazkova@students.skola.cz', 1, 1, 0),
  ('Matěj Kučera', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'kucera@students.skola.cz', 3, 1, 0),
  ('Adéla Veselá', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'vesela@students.skola.cz', 2, 1, 0),
  ('Vojtěch Horák', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'horak@students.skola.cz', 1, 1, 0),
  ('Natálie Němcová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'nemcova@students.skola.cz', 3, 1, 0),
  ('Tomáš Marek', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'marek@students.skola.cz', 2, 1, 0),
  ('Kristýna Pokorná', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'pokorna@students.skola.cz', 3, 1, 0),
  ('David Pospíšil', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'pospisil@students.skola.cz', 1, 1, 0),
  ('Barbora Hájková', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'hajkova@students.skola.cz', 2, 1, 0),
  ('Lukáš Jelínek', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'jelinek@students.skola.cz', 3, 1, 0),
  ('Karolína Králová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'kralova@students.skola.cz', 1, 1, 0),
  ('Adam Růžička', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'ruzicka@students.skola.cz', 2, 1, 0),
  ('Veronika Benešová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'benesova@students.skola.cz', 3, 1, 0),
  ('Martin Fiala', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'fiala@students.skola.cz', 2, 1, 0),
  ('Anna Sedláčková', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'sedlackova@students.skola.cz', 1, 1, 0),
  ('Josef Doležal', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'dolezal@skola.cz', 3, 2, 0),
  ('Hana Zemanová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'zemanova@skola.cz', 3, 2, 0),
  ('Pavel Kolář', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'kolar@skola.cz', 3, 3, 0),
  ('Jan Svoboda', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'svoboda@students.skola.cz', 3, 1, 0),
  ('Klára Novotná', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'novotna@students.skola.cz', 2, 1, 0),
  ('Daniel Malý', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'maly@students.skola.cz', 1, 1, 0),
  ('Zuzana Krejčí', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'krejci@students.skola.cz', 3, 1, 0),
  ('Ondřej Bartoš', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'bartos@students.skola.cz', 2, 1, 0),
  ('Simona Vlčková', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'vlckova@students.skola.cz', 1, 1, 0),
  ('Marek Šimek', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'simek@students.skola.cz', 3, 1, 0),
  ('Nikola Urbanová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'urbanova@students.skola.cz', 2, 1, 0),
  ('Jiří Kopecký', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'kopecky@students.skola.cz', 1, 1, 0),
  ('Petra Holubová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'holubova@students.skola.cz', 3, 1, 0),
  ('Štěpán Říha', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'riha@students.skola.cz', 2, 1, 0),
  ('Eva Machová', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'machova@students.skola.cz', 1, 1, 0),
  ('Roman Beneš', '$2y$10$tg1NiyuieHOMQcov24MnGOTybG4QrEc/cdHMw6cxVptIEZpui4YSu', 'benes@students.skola.cz', 3, 1, 0);
