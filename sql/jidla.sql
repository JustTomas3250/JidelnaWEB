-- Tabulka jídel (img = název souboru v src/public/data/jidla/)

CREATE TABLE IF NOT EXISTS `Jidla` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `nazev`     VARCHAR(50)  NOT NULL,
  `typ`       VARCHAR(15)  NOT NULL,
  `popis`     VARCHAR(255) DEFAULT NULL,
  `alergeny`  VARCHAR(50)  DEFAULT NULL,
  `img`       VARCHAR(100) DEFAULT NULL,
  `cena`      INT(11)      DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- základní data (fotky jsou v gitu ve složce src/public/data/jidla/)
INSERT IGNORE INTO `Jidla` (`id`, `nazev`, `typ`, `popis`, `alergeny`, `img`, `cena`) VALUES
  (2, 'Svíčková na smetaně', 's masem', 'hovězí maso, omáčka, knedlík', '1, 3, 7', 'svickova.jpeg', 53),
  (3, 'Knedlo vepřo zelo', 's masem', 'vepřová pečeně, dušené zelí, houskový knedlík', '1, 3, 7', 'knedloVeproZelo.jpg', 48),
  (4, 'Smažený sýr s bramborem', 'bezmasé', 'smažený eidam, brambory, tatarská omáčka', '1, 3, 7, 10', 'smazenySyr.jpg', 35),
  (5, 'Kuřecí řízek s bramborovou kaší', 's masem', 'kuřecí řízek, bramborová kaše s máslem, okurka', '1, 3, 7', 'kureciRizek.jpg', 45),
  (6, 'Rajská omáčka s knedlíkem', 's masem', 'hovězí maso, sladkokyselá rajská omáčka, houskový knedlík', '1, 3, 7, 9', 'rajska.jpg', 43),
  (7, 'Ovocné knedlíky', 'sladké', 'jahodové knedlíky s tvarohem, cukrem a rozpuštěným máslem', '1, 3, 7', 'ovocneKnedliky.jpg', 41),
  (8, 'Kuře na paprice', 's masem', 'kuřecí kostky, omáčka, knedlík', '1, 3, 7', 'kureNaPaprice.jpg', 44),
  (9, 'Dukátové buchtičky s krémem', 'sladké', 'kynuté buchty, vanilkový krém', '1, 3, 7', 'buchtickySKremem.jpg', 38),
  (10, 'Hrachová kaše', 'bezmasé', 'hrachová kaše, vařené vajíčko, cibulka, chléb', '1, 3', 'hrachovaKase.jpg', 36),
  (11, 'Obalované filé se sýrem', 's masem', 'rybí filé, sýr, bramborová kaše', '1, 3, 4, 5, 6, 7, 8, 11', 'fileSeSyrem.jpg', 47),
  (12, 'Halušky se zelím a slaninou', 's masem', 'bramborové halušky, zelí, slanina', '1, 3', 'halusky.jpg', 41),
  (13, 'Segedínský guláš', 's masem', 'vepřové maso, omáčka, kynutý knedlík', '1, 3, 5, 7, 9', 'segedinskyGulas.jpg', 48),
  (14, 'Boloňské špagety', 's masem', 'mleté maso, omáčka, těstoviny, sýr', '1, 7, 9', 'bolonske-spagety-2a9dd26b.jpg', 46),
  (15, 'Vepřová pečeně na přírodno', 's masem', 'vepřové maso, šťouchané brambory', '1, 7', 'veprovyNaPrirodno.jpg', 42),
  (16, 'Salát z čočky', 'bezmasé', 'čočka, zakysaná smetana, ředkvička, vařené vajíčko', '1, 3, 9', 'salatZCocky.jpg', 37),
  (17, 'Smažený květák', 'bezmasé', 'smažený květák, brambory, tatarská omáčka', '1, 3, 7, 10', 'kvetak.jpeg', 38),
  (18, 'Rozlítaný španělský ptáček', 's masem', 'maso, vařené vajíčko, omáčka, rýže', '1, 3, 10, 11', 'spanelskyPtacek.jpg', 42),
  (19, 'Koprová omáčka', 'bezmasé', 'omáčka, vařené vajíčko, knedlík', '1, 3, 6, 7', 'koprovka.jpg', 39),
  (20, 'Vepřový guláš po srbsku', 's masem', 'vepřové kostky, omáčka, bramborové noky', '1, 3, 6, 7, 9', NULL, 45),
  (21, 'Hovězí štěpánská pečeně', 's masem', 'hovězí pečeně, vajíčko, omáčka, jasmínová rýže', '1, 6, 7, 9, 10', 'stepanska.jpeg', 43),
  (22, 'Čevabčiči', 's masem', 'mleté maso, brambory, hořčice, cibule', '1, 3, 6, 7, 9, 10', 'cevabcici.jpeg', 38),
  (23, 'Krupicová kaše', 'sladké', 'krupicová kaše, máslo, kakao, ovoce', '1, 7', 'krupicka.jpg', 34),
  (24, 'Mexické fazole', 'bezmasé', 'fazole, pikantní omáčka, chléb', '1', 'mexickeFazole.jpeg', 42),
  (25, 'Čočka na kyselo', 'bezmasé', 'čočka, vařené vajíčko, okurka, rohlík', '1, 3', 'cockaNaKyselo.jpg', 38),
  (26, 'Dušená mrkev', 's masem', 'vepřové kostky, dušená mrkev, rozpek', '1, 9', 'dusenaMrkev.jpeg', 48),
  (27, 'Rybí filé excluzive', 's masem', 'rybí filé, bramborová kaše, okurka', '1, 3, 4, 5, 6, 7, 8, 11', 'rfe.jpeg', 51),
  (28, 'Schwábská vepřová pečeně', 's masem', 'vepřová rolka, špenát, bramborový knedlík', '1, 3, 7, 10', 'jidlo-Schwábská vepřová pečeně-767dba69.jpg', NULL);
