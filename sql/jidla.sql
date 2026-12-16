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
  (2, 'Svíčková na smetaně', 's masem', 'hovězí maso, omáčka, knedlík', '1, 3, 7', 'svickova-na-smetane-67b10a6d.jpg', 53),
  (3, 'Knedlo vepřo zelo', 's masem', 'vepřová pečeně, dušené zelí, houskový knedlík', '1, 3, 7', 'knedlo-vepro-zelo-6fb92f3b.jpg', 48),
  (4, 'Smažený sýr s bramborem', 'bezmasé', 'smažený eidam, brambory, tatarská omáčka', '1, 3, 7, 10', 'smazeny-syr-s-bramborem-8c508514.jpg', 35),
  (5, 'Kuřecí řízek s bramborovou kaší', 's masem', 'kuřecí řízek, bramborová kaše s máslem, okurka', '1, 3, 7', 'kureci-rizek-s-bramborovou-kasi-00c36a84.jpg', 45),
  (6, 'Rajská omáčka s knedlíkem', 's masem', 'hovězí maso, sladkokyselá rajská omáčka, houskový knedlík', '1, 3, 7, 9', 'rajska-omacka-s-knedlikem-04b8aca5.jpg', 43),
  (7, 'Ovocné knedlíky', 'sladké', 'jahodové knedlíky s tvarohem, cukrem a rozpuštěným máslem', '1, 3, 7', 'ovocne-knedliky-9315228d.jpg', 41),
  (8, 'Kuře na paprice', 's masem', 'kuřecí kostky, omáčka, knedlík', '1, 3, 7', 'kure-na-paprice-ead644c2.jpg', 44),
  (9, 'Dukátové buchtičky s krémem', 'sladké', 'kynuté buchty, vanilkový krém', '1, 3, 7', 'dukatove-buchticky-s-kremem-20bafaa5.jpg', 38),
  (10, 'Hrachová kaše', 'bezmasé', 'hrachová kaše, vařené vajíčko, cibulka, chléb', '1, 3', 'hrachova-kase-0eb5626d.jpg', 36),
  (11, 'Obalované filé se sýrem', 's masem', 'rybí filé, sýr, bramborová kaše', '1, 3, 4, 5, 6, 7, 8, 11', 'obalovane-file-se-syrem-c62e91fe.jpg', 47),
  (12, 'Halušky se zelím a slaninou', 's masem', 'bramborové halušky, zelí, slanina', '1, 3', 'halusky-se-zelim-a-slaninou-b9ef5c4a.jpg', 41),
  (13, 'Segedínský guláš', 's masem', 'vepřové maso, omáčka, kynutý knedlík', '1, 3, 5, 7, 9', 'segedinsky-gulas-ef5a5762.jpg', 48),
  (14, 'Boloňské špagety', 's masem', 'mleté maso, omáčka, těstoviny, sýr', '1, 7, 9', 'bolonske-spagety-2a9dd26b.jpg', 46),
  (15, 'Vepřová pečeně na přírodno', 's masem', 'vepřové maso, šťouchané brambory', '1, 7', 'veprova-pecene-na-prirodno-c6c61920.jpg', 42),
  (16, 'Salát z čočky', 'bezmasé', 'čočka, zakysaná smetana, ředkvička, vařené vajíčko', '1, 3, 9', 'salat-z-cocky-2a9fbc91.jpg', 37),
  (17, 'Smažený květák', 'bezmasé', 'smažený květák, brambory, tatarská omáčka', '1, 3, 7, 10', 'smazeny-kvetak-83a2857e.jpg', 38),
  (18, 'Rozlítaný španělský ptáček', 's masem', 'maso, vařené vajíčko, omáčka, rýže', '1, 3, 10, 11', 'rozlitany-spanelsky-ptacek-ccb9aa57.jpg', 42),
  (19, 'Koprová omáčka', 'bezmasé', 'omáčka, vařené vajíčko, knedlík', '1, 3, 6, 7', 'koprova-omacka-9a1e2ffe.jpg', 39),
  (20, 'Vepřový guláš po srbsku', 's masem', 'vepřové kostky, omáčka, bramborové noky', '1, 3, 6, 7, 9', NULL, 45),
  (21, 'Hovězí štěpánská pečeně', 's masem', 'hovězí pečeně, vajíčko, omáčka, jasmínová rýže', '1, 6, 7, 9, 10', 'hovezi-stepanska-pecene-f9e62875.jpg', 43),
  (22, 'Čevabčiči', 's masem', 'mleté maso, brambory, hořčice, cibule', '1, 3, 6, 7, 9, 10', 'cevabcici-71a4e312.jpg', 38),
  (23, 'Krupicová kaše', 'sladké', 'krupicová kaše, máslo, kakao, ovoce', '1, 7', 'krupicova-kase-51b7b05f.jpg', 34),
  (24, 'Mexické fazole', 'bezmasé', 'fazole, pikantní omáčka, chléb', '1', 'mexicke-fazole-dc8edf2a.jpg', 42),
  (25, 'Čočka na kyselo', 'bezmasé', 'čočka, vařené vajíčko, okurka, rohlík', '1, 3', 'cocka-na-kyselo-dfa1781a.jpg', 38),
  (26, 'Dušená mrkev', 's masem', 'vepřové kostky, dušená mrkev, rozpek', '1, 9', 'dusena-mrkev-dadc66f0.jpg', 48),
  (27, 'Rybí filé excluzive', 's masem', 'rybí filé, bramborová kaše, okurka', '1, 3, 4, 5, 6, 7, 8, 11', 'rybi-file-excluzive-b738686d.jpg', 51),
  (28, 'Schwábská vepřová pečeně', 's masem', 'vepřová rolka, špenát, bramborový knedlík', '1, 3, 7, 10', 'schwabska-veprova-pecene-b7ec7e40.jpg', NULL);
