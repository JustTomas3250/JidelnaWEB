# Jídelna

Webová aplikace školní jídelny: objednávání obědů, správa jídel a menu, správa uživatelů.
PHP 8.2 (vlastní MVC), MariaDB, Tailwind CSS, Docker.

## Spuštění

Potřeba [Docker](https://docs.docker.com/get-docker/) s Docker Compose. PHP, databázi i Node.js spouští Docker v kontejnerech.

### 1. Heslo k databázi

```sh
echo "libovolne-heslo" > db/password.txt
```

### 2. Spuštění kontejnerů

```sh
docker compose up --build
```

| služba | adresa | k čemu |
| --- | --- | --- |
| `server` | http://localhost:9000 | aplikace (PHP 8.2 + Apache) |
| `phpmyadmin` | http://localhost:9009 | správa databáze (přihlášení `root` + heslo z kroku 1) |
| `db` | localhost:3306 | MariaDB 11 |
| `tailwind` | – | při změně překládá `input.css` do `output.css` |

### 3. Databáze

Vytvořte databázi `jidelnadb` a v tomto pořadí spusťte
skripty ze složky `sql/`: `jidla`, `menu`, `uzivatele`, `objednavky`. Skripty vytvoří tabulky a naplní je
ukázkovými daty.

Nejrychleji jedním příkazem (kontejnery musí běžet):

```sh
docker compose exec -T db sh -c 'mariadb -uroot -p"$(cat /run/secrets/db-password)" -e "CREATE DATABASE IF NOT EXISTS jidelnadb COLLATE utf8mb4_uca1400_ai_ci"'
cat sql/jidla.sql sql/menu.sql sql/uzivatele.sql sql/objednavky.sql \
  | docker compose exec -T db sh -c 'mariadb -uroot -p"$(cat /run/secrets/db-password)" jidelnadb'
```

Skripty lze spustit opakovaně, data, která už v databázi jsou, se znovu nevloží.

### 4. Přihlášení

| role | e-mail | heslo |
| --- | --- | --- |
| strávník | `novak@students.skola.cz` | `heslo123` |
| kuchař | `slidilova@skola.cz` | `heslo123` |
| admin | `admin@skola.cz` | `admin` |
| super admin | `superadmin@skola.cz` | `superadmin` |

Dalších 38 ukázkových uživatelů (strávníci, 2 kuchaři, 1 admin) má heslo `heslo123`.
Nový uživatel a uživatel po resetu hesla dostane heslo `heslo` a při prvním přihlášení si ho musí změnit.

### Ukázková data

- 27 jídel s fotkami (fotky jsou v `src/public/data/jidla/`).
- Menu na pracovní dny od minulého týdne na 6 týdnů, 3 jídla denně.
- Objednávky strávníků nejvýš 2 týdny dopředu. Objednávky z minulých dnů jsou vyzvednuté.

Data menu a objednávek se počítají od dne, kdy se skripty spustí, takže jsou vždy aktuální.

### Zastavení

```sh
docker compose down       # zastaví kontejnery
docker compose down -v    # smaže i databázi
```