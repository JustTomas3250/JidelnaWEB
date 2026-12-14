<?php
/** @var array $dny     [datum => ['menu' => …, 'objednavka' => …]] – dnes a zítra (role 1–3) */
/** @var array $dalsi   další objednávky po zítřku (strávník) */
/** @var array $bezMenu dny bez menu, které jde ještě doplnit (kuchař, admin) */
/** @var array $pocty   [oprávnění => počet uživatelů] (admin, super admin) */

use App\Core\Auth;
use App\Models\Objednavky;
use App\Models\Uzivatel;

$uzivatel   = Auth::user();
$krestni    = explode(' ', $uzivatel['jmeno'])[0];
$jeStravnik = $uzivatel['opravneni'] == 1;
$jeKuchar   = Auth::jeKuchar();
$dnes       = date('Y-m-d');

$nadpis = match ((int) $uzivatel['opravneni']) {
    1       => 'Na co máš dneska chuť?',
    2, 3    => 'Co se dneska vaří?',
    default => 'Přehled jídelny',
};
$odkaz = 'mt-auto pt-4 font-display font-medium text-tangerine-dark hover:underline';
?>
<section class="mb-10">
    <p class="font-display text-lg text-tangerine-dark">Ahoj, <?= e($krestni) ?>! <span aria-hidden="true">👋</span></p>
    <h1 class="text-4xl md:text-5xl"><?= $nadpis ?></h1>
</section>

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($dny ?? [] as $datum => $den) :
        $menu = $den['menu'];
        $objednavka = $den['objednavka'];
        $lzeMenit = Objednavky::lzeObjednat($datum);
    ?>
        <div class="card flex flex-col <?= $datum === $dnes ? 'bg-lavender/70' : 'bg-white' ?>">
            <h2 class="text-2xl"><?= $datum === $dnes ? 'Dnes' : 'Zítra' ?></h2>
            <p class="text-sm text-ink-soft"><?= Objednavky::nazevDne($datum) ?></p>

            <div class="mt-3">
                <?php if ($jeStravnik && $objednavka) : ?>
                    <span class="chip mb-1 bg-tangerine-dark text-white">✓ Objednáno</span>
                    <a href="/Jidlo/<?= (int) $objednavka['jidlo_id'] ?>" class="block text-xl leading-tight hover:underline"><?= e($objednavka['nazev']) ?></a>
                <?php elseif (!$menu) : ?>
                    <p class="text-ink-soft">Nevaří se. <span aria-hidden="true">😕</span></p>
                <?php elseif ($jeStravnik) : ?>
                    <p class="text-ink-soft">Nic objednáno.</p>
                    <ul class="mt-2 list-inside list-disc text-sm">
                        <?php foreach ($menu as $m) : ?>
                            <li><?= e($m['nazev']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <ul class="flex flex-col gap-1">
                        <?php foreach ($menu as $m) : ?>
                            <li class="flex justify-between gap-3">
                                <span><?= e($m['nazev']) ?></span>
                                <strong class="shrink-0"><?= (int) $m['pocet_objednavek'] ?>×</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="mt-2 border-t-2 border-cream-dark pt-2 text-sm font-semibold">
                        Celkem objednáno: <?= array_sum(array_column($menu, 'pocet_objednavek')) ?>
                    </p>
                <?php endif; ?>

                <?php if ($lzeMenit && ($menu || $jeKuchar)) : ?>
                    <p class="mt-3 text-sm text-ink-soft">
                        <span aria-hidden="true">⏰</span>
                        <?= $jeKuchar ? 'Menu jde měnit' : 'Objednat nebo změnit jde' ?>
                        do <strong class="text-ink">dneška <?= Objednavky::uzaverka($datum)->format('G:i') ?></strong>
                    </p>
                <?php endif; ?>
            </div>

            <a href="/Objednavky?den=<?= $datum ?>" class="<?= $odkaz ?>"><?= $jeKuchar ? 'Upravit menu' : 'Objednávky' ?> →</a>
        </div>
    <?php endforeach; ?>

    <?php if (isset($dalsi)) : ?>
        <div class="card flex flex-col bg-mint/60">
            <h2 class="text-2xl">Další objednávky</h2>
            <?php if ($dalsi) : ?>
                <ul class="mt-3 flex flex-col gap-2">
                    <?php foreach ($dalsi as $o) : ?>
                        <li>
                            <span class="text-sm text-ink-soft"><?= Objednavky::nazevDne($o['datum']) ?></span>
                            <a href="/Jidlo/<?= (int) $o['jidlo_id'] ?>" class="block leading-tight hover:underline"><?= e($o['nazev']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="mt-3 text-ink-soft">Dopředu nemáš nic objednáno.</p>
            <?php endif; ?>
            <a href="/Objednavky" class="<?= $odkaz ?>">Objednat dopředu →</a>
        </div>
    <?php endif; ?>

    <?php if (isset($bezMenu)) : ?>
        <div class="card flex flex-col bg-peach/60">
            <h2 class="text-2xl">Chybí menu</h2>
            <?php if ($bezMenu) : ?>
                <p class="mt-1 text-sm text-ink-soft">Pracovní dny v příštích 14 dnech, kdy se zatím nic nevaří:</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    <?php foreach ($bezMenu as $datum) : ?>
                        <li><a href="/Objednavky?den=<?= $datum ?>" class="chip bg-white hover:bg-cream-dark"><?= Objednavky::nazevDne($datum) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="mt-3 text-ink-soft">Na příštích 14 dní je všechno naplánované. <span aria-hidden="true">🎉</span></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($pocty)) : ?>
        <div class="card flex flex-col bg-lemon/60">
            <h2 class="text-2xl">Uživatelé</h2>
            <ul class="mt-3 flex flex-col gap-1">
                <?php foreach (['stravnici' => 1, 'kuchari' => 2, 'admini' => 3] as $zalozka => $prava) : ?>
                    <li>
                        <a href="/Uzivatele/<?= $zalozka ?>" class="flex justify-between gap-3 hover:underline">
                            <span><?= ucfirst(Uzivatel::OPRAVNENI[$prava]) ?></span>
                            <strong><?= (int) ($pocty[$prava] ?? 0) ?></strong>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="/Uzivatele/stravnici" class="<?= $odkaz ?>">Spravovat uživatele →</a>
        </div>
    <?php endif; ?>
</div>
