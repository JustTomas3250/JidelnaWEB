<?php /** @var array $data */

use App\Core\Auth;

$uzivatel = Auth::user();
$krestni = explode(' ', $uzivatel['jmeno'] ?? '')[0];
$dnes = new DateTime('now', new DateTimeZone('Europe/Prague'));

?>
<section class="mb-10">
    <p class="font-display text-lg text-tangerine-dark">Ahoj, <?= htmlspecialchars($krestni) ?>! <span aria-hidden="true">👋</span></p>
    <h1 class="text-4xl md:text-5xl">Na co máš dneska chuť?</h1>
</section>

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <!-- Jídelníček -->
    <!--<a href="/Jidla" class="card group bg-peach/70 transition hover:-translate-y-1 hover:rotate-[-0.5deg]">
        <h2 class="mt-4 text-2xl">Jídelníček</h2>
        <p class="mt-1 text-ink-soft">Podívej se, co se bude vařit.</p>
        <span class="mt-4 inline-block font-display font-medium text-tangerine-dark group-hover:underline">Otevřít →</span>
    </a>-->

    <!-- Stav konta -->
    <div class="card bg-mint/70">
        <h2 class="mt-4 text-2xl">Stav konta</h2>
        <p class="mt-1 font-display text-3xl font-semibold">
            <?= number_format((float) $uzivatel['stav_konta'], 2, ',', ' ') ?> Kč
        </p>
    </div>

    <!-- dnešní objednávka -->
    <?php if (empty($data['dnesniJidlo'])) : ?>
        <div href="/Jidlo/<?= $data['dnesniJidlo']['jidlo_id'] ?>" class="card bg-lavender/70">
            <h2 class="mt-4 text-2xl">Dnešní objednávka</h2>
            <p class="mt-1 text-ink-soft">Na dnešek nemáte nic objednáno</p>
        </div>
    <?php else : ?>
        <a href="/Jidlo/<?= $data['dnesniJidlo']['jidlo_id'] ?>" class="card group bg-lavender/70 transition hover:-translate-y-1 hover:rotate-[0.5deg]">
            <h2 class="mt-4 text-2xl">Dnešní objednávka</h2>
            <p class="mt-1 text-ink-soft">
                <?= $dnes->format('d.m.Y') . " -> " . $data['dnesniJidlo']['nazev'] ?>
            </p>
            <span class="mt-4 inline-block font-display font-medium text-tangerine-dark group-hover:underline">Otevřít →</span>
        </a>
    <?php endif; ?>
</div>
