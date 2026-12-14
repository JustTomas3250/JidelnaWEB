<?php
/** @var array $data */

use App\Core\Auth;

$uzivatel = Auth::user();
$csrf = htmlspecialchars(Auth::csrfToken());

$chyba  = $data['chyba'] ?? null;
$uspech = $data['uspech'] ?? null;
$prvniPrihlaseni = !empty($uzivatel['prvni_prihlaseni']);

$porce     = [1 => '7–10 let', 2 => '11–14 let', 3 => '15+ let'];
$opravneni = [1 => 'strávník', 2 => 'kuchař', 3 => 'admin', 4 => 'super admin'];
$jeStravnik = $uzivatel['opravneni'] == 1;
?>

<section class="mb-8">
    <h1 class="text-4xl md:text-5xl">Tvůj účet</h1>
    <p class="mt-2 text-ink-soft">Zde můžeš vidět informace o tobě a změnit si heslo.</p>
</section>

<?php if ($prvniPrihlaseni) : ?>
    <div class="mb-6 flex items-start gap-4 rounded-blob border-2 border-tangerine bg-lemon p-5" role="alert">
        <span class="text-3xl" aria-hidden="true">🔑</span>
        <div>
            <p class="font-display text-xl font-semibold">Vítej v jídelně! Nejdřív si nastav vlastní heslo.</p>
            <p class="mt-1 text-ink-soft">Přihlásil ses heslem od správce. Dokud si ho nezměníš, ostatní stránky zůstanou zamčené.</p>
        </div>
    </div>
<?php endif; ?>

<div class="grid gap-6 md:grid-cols-2 md:items-start">
    <!-- informace o uživateli -->
    <div class="card">
        <div class="flex items-center gap-4">
            <span class="grid size-16 shrink-0 place-items-center rounded-full bg-peach text-3xl" aria-hidden="true">👤</span>
            <div class="min-w-0">
                <h2 class="truncate text-2xl"><?= htmlspecialchars($uzivatel['jmeno']) ?></h2>
                <span class="chip mt-1 bg-lavender text-sm">🪪 <?= $opravneni[$uzivatel['opravneni']] ?? '?' ?></span>
            </div>
        </div>

        <dl class="mt-6 divide-y-2 divide-cream-dark">
            <div class="flex items-center justify-between gap-4 py-3">
                <dt class="text-ink-soft">📧 E-mail</dt>
                <dd class="truncate font-semibold"><?= htmlspecialchars($uzivatel['email']) ?></dd>
            </div>
            <?php if ($jeStravnik) : ?>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-ink-soft">🥄 Velikost porce</dt>
                    <dd class="font-semibold"><?= $porce[$uzivatel['velikost_porce']] ?? '?' ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-ink-soft">💰 Stav konta</dt>
                    <dd class="font-semibold tabular-nums"><?= number_format((float) $uzivatel['stav_konta'], 2, ',', ' ') ?> Kč</dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>

    <!-- změna hesla -->
    <div class="card <?= $prvniPrihlaseni ? 'border-tangerine' : '' ?>">
        <h2 class="text-2xl">🔒 Změna hesla</h2>

        <?php if ($chyba) : ?>
            <p class="mt-4 rounded-2xl bg-rose px-4 py-3 font-semibold" role="alert">😕 <?= htmlspecialchars($chyba) ?></p>
        <?php elseif ($uspech) : ?>
            <p class="mt-4 rounded-2xl bg-mint px-4 py-3 font-semibold" role="status">✅ <?= htmlspecialchars($uspech) ?></p>
        <?php endif; ?>

        <form method="post" action="/ZmenitHeslo" class="mt-4 flex flex-col gap-4">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold">Současné heslo</span>
                <input type="password" name="soucasne_heslo" required autocomplete="current-password" class="input"
                       <?= $prvniPrihlaseni ? 'autofocus' : '' ?>>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold">Nové heslo</span>
                <input type="password" name="nove_heslo" required minlength="8" autocomplete="new-password" class="input">
                <span class="text-sm text-ink-soft">Alespoň 8 znaků.</span>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold">Nové heslo znovu</span>
                <input type="password" name="nove_heslo_znovu" required minlength="8" autocomplete="new-password" class="input">
            </label>

            <button type="submit" class="btn btn-primary mt-2 w-full">Změnit heslo</button>
        </form>
    </div>
</div>
