# Jídelna

Webová aplikace školní jídelny: objednávání obědů, správa jídel a menu, správa uživatelů.
PHP (vlastní MVC), MariaDB, Tailwind CSS, Docker.

## Spuštění

```sh
echo "heslo-k-db" > db/password.txt   # heslo k databázi (není v gitu)
docker compose up --build             # web http://localhost:9000, phpMyAdmin http://localhost:9009
docker compose watch                  # synchronizace změn v src/ do kontejneru
```

Tabulky vytvoří skripty ve složce `sql/` (pořadí: `jidla`, `menu`, `uzivatele`, `objednavky`).
CSS se překládá automaticky ve službě `tailwind` (z `src/public/tailwind/input.css` do `src/public/css/output.css`).

## Struktura

| složka | obsah |
| --- | --- |
| `src/public/index.php` | vstupní bod, autoloader, pomocné funkce `e()` a `csrf()` |
| `src/routes.php` | URL → controller, oprávnění, POST akce |
| `src/core/` | router (`App`), přihlášení (`Auth`), databáze, základní `Controller` |
| `src/controllers/`, `src/models/`, `src/views/` | MVC |
| `src/public/js/` | `dialogy.js` (okna a potvrzení), `hledaniJidel.js` (hledání a filtr jídel) |

## Oprávnění

1 strávník · 2 kuchař · 3 admin · 4 super admin. Nový uživatel i uživatel po resetu hesla
má heslo `heslo` a při prvním přihlášení si ho musí změnit.
