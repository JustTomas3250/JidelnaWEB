<?php

use App\Core\Auth;

$uzivatel = Auth::user();
$krestni = explode(' ', $uzivatel['jmeno'] ?? '')[0];
?>
<section class="mb-10">
    <p class="font-display text-lg text-tangerine-dark">Ahoj, <?= htmlspecialchars($krestni) ?>! <span aria-hidden="true">👋</span></p>
    <h1 class="text-4xl md:text-5xl">Na co máš dneska chuť?</h1>
</section>

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <a href="/Jidla" class="card group bg-peach/70 transition hover:-translate-y-1 hover:rotate-[-0.5deg]">
        <span class="text-5xl" aria-hidden="true">🍲</span>
        <h2 class="mt-4 text-2xl">Jídelníček</h2>
        <p class="mt-1 text-ink-soft">Podívej se, co se bude vařit.</p>
        <span class="mt-4 inline-block font-display font-medium text-tangerine-dark group-hover:underline">Otevřít →</span>
    </a>

    <div class="card bg-mint/70">
        <span class="text-5xl" aria-hidden="true">💰</span>
        <h2 class="mt-4 text-2xl">Stav konta</h2>
        <p class="mt-1 font-display text-3xl font-semibold">
            <?= number_format((float) $uzivatel['stav_konta'], 2, ',', ' ') ?> Kč
        </p>
    </div>

    <div class="card bg-lavender/70">
        <span class="text-5xl" aria-hidden="true">🥄</span>
        <h2 class="mt-4 text-2xl">Moje porce</h2>
        <p class="mt-1 text-ink-soft">Velikost porce podle tvé věkové kategorie.</p>
    </div>
</div>
