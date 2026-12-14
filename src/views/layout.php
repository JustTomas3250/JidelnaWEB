<?php
/** @var string $title */
/** @var string $viewPath */

use App\Core\Auth;

$uzivatel = Auth::user();
$porce = [1 => '7–10 let', 2 => '11–14 let', 3 => '15+ let'];
$opravneni = [1 => 'strávník', 2 => 'kuchař', 3 => 'admin', 4 => 'super admin'];

// první část URL (např. "Jidla" z "/Jidla" i z "/Jidlo/2") – pro zvýraznění aktivní položky menu
$aktualniStranka = explode('/', trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'))[0];

$menu = [
    ''                      => ['label' => 'Nástěnka',     'ikona' => '🏠', 'aktivni' => [''],          'auth' => [1, 2, 3]],
    'Objednavky'            => ['label' => 'Objednávky',   'ikona' => '🕰️', 'aktivni' => ['Objednavky'],'auth' => [1, 2, 3]],
    'Jidla'                 => ['label' => 'Všechna jídla','ikona' => '🍲', 'aktivni' => ['Jidla'],     'auth' => [1, 2, 3]],
    'Uzivatele/stravnici'   => ['label' => 'Uživatelé',    'ikona' => '👤', 'aktivni' => ['Uzivatele'], 'auth' => [3, 4]],
    'Ucet'                  => ['label' => 'Účet',         'ikona' => '🔒', 'aktivni' => ['Ucet'],      'auth' => [1, 2, 3, 4]]
];
?>
<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> · Jídelna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/output.css">
</head>

<body class="flex min-h-screen flex-col">
    <?php if ($uzivatel) : ?>
        <header class="relative bg-tangerine">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-3 px-4 py-3">
                <!-- logo -->
                <a href="/" class="flex items-center gap-2">
                    <span class="grid size-11 place-items-center rounded-full bg-cream text-2xl shadow-[0_3px_0_0_var(--color-tangerine-dark)]">🍽️</span>
                    <span class="font-display text-2xl font-semibold text-ink">Jídelna</span>
                </a>

                <!-- menu -->
                <nav class="order-last -mx-4 flex w-full gap-1 overflow-x-auto px-4 pb-1 md:order-0 md:mx-0 md:w-auto md:p-0">
                    <?php foreach ($menu as $url => $polozka) : 
                        if (!in_array($uzivatel['opravneni'], $polozka['auth'])) continue;
                        ?>
                        <a href="/<?= $url ?>"
                           class="nav-link <?= in_array($aktualniStranka, $polozka['aktivni'], true) ? 'is-active' : '' ?>">
                            <span aria-hidden="true"><?= $polozka['ikona'] ?></span> <?= $polozka['label'] ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- info o uživateli -->
                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <span class="chip bg-cream/90" title="Přihlášený strávník">
                        <span aria-hidden="true">👤</span> <?= $uzivatel['jmeno'] ?>
                    </span>
                    <?php if ($uzivatel['opravneni'] == 1) : ?>
                        <span class="chip bg-lemon" title="Velikost porce">
                            <span aria-hidden="true">🥄</span> <?= $porce[$uzivatel['velikost_porce']] ?? '?' ?>
                        </span>
                        <span class="chip bg-mint" title="Stav konta">
                            <span aria-hidden="true">💰</span> <?= number_format((float) $uzivatel['stav_konta'], 2, ',', ' ') ?> Kč
                        </span>
                    <?php endif ?>
                    <span class="chip bg-lavender" title="Stav konta">
                        <span aria-hidden="true">🪪</span> <?= $opravneni[$uzivatel['opravneni']] ?>
                    </span>

                    <form method="post" action="/Odhlaseni">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <button type="submit" class="btn btn-soft py-1 text-sm">Odhlásit</button>
                    </form>
                </div>
            </div>

            <!-- vlnitý spodní okraj lišty -->
            <svg class="absolute top-full left-0 h-4 w-full text-tangerine" viewBox="0 0 120 8" preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor" d="M0 0h120v2c-5 0-5 6-10 6s-5-6-10-6-5 6-10 6-5-6-10-6-5 6-10 6-5-6-10-6-5 6-10 6-5-6-10-6-5 6-10 6-5-6-10-6-5 6-10 6-5-6-10-6-5 6-10 6S5 2 0 2z" />
            </svg>
        </header>
    <?php endif; ?>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 pt-10 pb-12">
        <?php require_once $viewPath . '.php'; ?>
    </main>

    <footer class="py-6 text-center text-sm text-ink-soft">
        Dobrou chuť!
    </footer>
</body>

</html>
