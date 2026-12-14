<?php

use App\Core\Auth;
use App\Models\Uzivatel;

$uzivatel = Auth::user();
$prvniPrihlaseni = (bool) $uzivatel['prvni_prihlaseni'];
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
                <h2 class="truncate text-2xl"><?= e($uzivatel['jmeno']) ?></h2>
                <span class="chip mt-1 bg-lavender text-sm">🪪 <?= Uzivatel::OPRAVNENI[$uzivatel['opravneni']] ?? '?' ?></span>
            </div>
        </div>

        <dl class="mt-6 divide-y-2 divide-cream-dark">
            <div class="flex items-center justify-between gap-4 py-3">
                <dt class="text-ink-soft">📧 E-mail</dt>
                <dd class="truncate font-semibold"><?= e($uzivatel['email']) ?></dd>
            </div>
            <?php if ($uzivatel['opravneni'] == 1) : ?>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-ink-soft">🥄 Velikost porce</dt>
                    <dd class="font-semibold"><?= Uzivatel::PORCE[$uzivatel['velikost_porce']] ?? '?' ?></dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>

    <!-- změna hesla (výsledek ukáže hláška nahoře) -->
    <div class="card <?= $prvniPrihlaseni ? 'border-tangerine' : '' ?>">
        <h2 class="text-2xl">🔒 Změna hesla</h2>

        <form method="post" action="/ZmenitHeslo" class="mt-4 flex flex-col gap-4">
            <?= csrf() ?>

            <label class="field">
                <span>Současné heslo</span>
                <input type="password" name="soucasne_heslo" required autocomplete="current-password" class="input"
                       <?= $prvniPrihlaseni ? 'autofocus' : '' ?>>
            </label>

            <label class="field">
                <span>Nové heslo</span>
                <input type="password" name="nove_heslo" required minlength="8" autocomplete="new-password" class="input">
                <span class="text-sm text-ink-soft">Alespoň 8 znaků.</span>
            </label>

            <label class="field">
                <span>Nové heslo znovu</span>
                <input type="password" name="nove_heslo_znovu" required minlength="8" autocomplete="new-password" class="input">
            </label>

            <button type="submit" class="btn btn-primary mt-2 w-full">Změnit heslo</button>
        </form>
    </div>
</div>
