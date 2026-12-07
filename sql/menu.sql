--tabulka menu

CREATE TABLE IF NOT EXISTS `Menu` (
	`datum`         DATE        NOT NULL,
    `jidlo_id`      INT         NOT NULL,
	`cena`          DECIMAL     NOT NULL,
	PRIMARY KEY (`datum`, `jidlo_id`),
	CONSTRAINT `fk_jidlo`
    FOREIGN KEY (`jidlo_id`)
    REFERENCES jidelnadb.Jidla(`id`)
)
