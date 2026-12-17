<?php
/** @var string $title */
/** @var string $viewPath */

use App\Core\Auth;
use App\Models\Uzivatel;

$prihlaseny = Auth::user();

// jednorázová hláška z poslední akce (nastavuje Controller::uspech/chyba)
$zprava = $_SESSION['zprava'] ?? null;
unset($_SESSION['zprava']);

// první část URL ("Jidla" z "/Jidla" i "/Jidlo/2") – pro zvýraznění aktivní položky menu
$aktualniStranka = explode('/', trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'))[0];

$navigace = [
    ''                    => ['label' => 'Nástěnka',      'ikona' => '🏠', 'aktivni' => [''],                 'auth' => [1, 2, 3, 4]],
    'Objednavky'          => ['label' => 'Objednávky',    'ikona' => '🕰️', 'aktivni' => ['Objednavky'],       'auth' => [1, 2, 3]],
    'Jidla'               => ['label' => 'Všechna jídla', 'ikona' => '🍲', 'aktivni' => ['Jidla', 'Jidlo'],   'auth' => [1, 2, 3]],
    'Uzivatele/stravnici' => ['label' => 'Uživatelé',     'ikona' => '👤', 'aktivni' => ['Uzivatele'],        'auth' => [3, 4]],
    'Ucet'                => ['label' => 'Účet',          'ikona' => '🔒', 'aktivni' => ['Ucet'],             'auth' => [1, 2, 3, 4]],
];
?>
<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> · Jídelna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/output.css">
    <script src="/js/dialogy.js" defer></script>
</head>

<body class="flex min-h-screen flex-col">
    <?php if ($prihlaseny) : ?>
        <header class="relative bg-tangerine">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-3 px-4 py-3">
                <a href="/" class="flex items-center gap-2">
                    <span class="grid size-11 place-items-center rounded-full bg-cream text-2xl shadow-[0_3px_0_0_var(--color-tangerine-dark)]">🍽️</span>
                    <span class="font-display text-2xl font-semibold text-ink">Jídelna</span>
                </a>

                <nav class="order-last -mx-4 flex w-full gap-1 overflow-x-auto px-4 pb-1 md:order-0 md:mx-0 md:w-auto md:p-0">
                    <?php foreach ($navigace as $url => $polozka) :
                        if (!in_array($prihlaseny['opravneni'], $polozka['auth'])) continue;
                        $aktivni = in_array($aktualniStranka, $polozka['aktivni'], true);
                    ?>
                        <a href="/<?= $url ?>" class="nav-link <?= $aktivni ? 'is-active' : '' ?>" <?= $aktivni ? 'aria-current="page"' : '' ?>>
                            <span aria-hidden="true"><?= $polozka['ikona'] ?></span> <?= $polozka['label'] ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <span class="chip bg-cream/90" title="Přihlášený uživatel">
                        <span aria-hidden="true">👤</span> <?= e($prihlaseny['jmeno']) ?>
                    </span>
                    <?php if ($prihlaseny['opravneni'] == 1) : ?>
                        <span class="chip bg-lemon" title="Velikost porce">
                            <span aria-hidden="true">🥄</span> <?= Uzivatel::PORCE[$prihlaseny['velikost_porce']] ?? '?' ?>
                        </span>
                    <?php endif ?>
                    <span class="chip bg-lavender" title="Oprávnění">
                        <span aria-hidden="true">🪪</span> <?= Uzivatel::OPRAVNENI[$prihlaseny['opravneni']] ?? '?' ?>
                    </span>

                    <form method="post" action="/Odhlaseni">
                        <?= csrf() ?>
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
        <!-- id="zprava": sem objednavky.js vkládá hlášku po AJAXové akci -->
        <div id="zprava">
            <?php if ($zprava) : ?>
                <p class="alert <?= $zprava['chyba'] ? 'alert-chyba' : 'alert-ok' ?>" role="<?= $zprava['chyba'] ? 'alert' : 'status' ?>">
                    <?= $zprava['chyba'] ? '😕' : '✅' ?> <?= e($zprava['text']) ?>
                </p>
            <?php endif; ?>
        </div>

        <?php require_once $viewPath . '.php'; ?>
    </main>

    <footer class="py-6 text-center text-sm text-ink-soft">
        Dobrou chuť!
    </footer>

    <!-- sdílené potvrzení pro formuláře s data-potvrdit -->
    <dialog id="dialog-potvrdit" class="dialog">
        <div class="flex flex-col items-center p-7 text-center">
            <span class="grid size-16 place-items-center rounded-full bg-rose text-3xl" aria-hidden="true">⚠️</span>
            <h3 class="mt-4 text-2xl"></h3>
            <p class="mt-2 text-ink-soft"></p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" data-zavrit class="btn btn-soft flex-1" autofocus>Ne, nechat</button>
                <button type="button" data-potvrdit-ano class="btn btn-danger flex-1">Ano</button>
            </div>
        </div>
    </dialog>
</body>

</html>
