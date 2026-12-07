<?php /** @var array $data */

use App\Core\Auth;
use App\Models\Objednavky;

$uzivatel = Auth::user();

$tz = new DateTimeZone('Europe/Prague');
$dnes = (new DateTimeImmutable('now', $tz))->format('Y-m-d');

// ověří, že text je opravdu datum v daném formátu
$parsuj = function ($text, $format) use ($tz) {
    $d = DateTimeImmutable::createFromFormat('!' . $format, (string) $text, $tz);
    return ($d && $d->format($format) === $text) ? $d : null;
};

$vybranyDen = $parsuj($_GET['den'] ?? '', 'Y-m-d') ?? new DateTimeImmutable($dnes, $tz);
$prvniDen   = $parsuj($_GET['mesic'] ?? '', 'Y-m') ?? $vybranyDen->modify('first day of this month');

$mesiceCz = ['leden', 'únor', 'březen', 'duben', 'květen', 'červen',
             'červenec', 'srpen', 'září', 'říjen', 'listopad', 'prosinec'];
$dnyCz    = ['pondělí', 'úterý', 'středa', 'čtvrtek', 'pátek', 'sobota', 'neděle'];
$dnyCzZkrat = ['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'];

$pocetDni     = (int) $prvniDen->format('t');
$prazdnaPole  = (int) $prvniDen->format('N') - 1;
$predchozi    = $prvniDen->modify('-1 month')->format('Y-m');
$dalsi        = $prvniDen->modify('+1 month')->format('Y-m');
$vybrany      = $vybranyDen->format('Y-m-d');

$dnySMenu = array_flip($data['dnySMenu'] ?? []);

$dnesniMenu = [];
foreach ($data['menu'] as $m) {
    if ($m['datum'] == $vybrany)
        array_push($dnesniMenu, $m);
}

$dnyVybrano = array_flip(array_column($data['objednavky'], 'datum'));

// objednané jídlo na vybraný den (null = nic objednáno)
$index = array_search($vybrany, array_column($data['objednavky'], 'datum'));
$objednaneJidloId = ($index !== false) ? $data['objednavky'][$index]['jidlo_id'] : null;

// uzávěrka: předchozí den ve 12:00
$uzaverka   = Objednavky::uzaverka($vybrany);
$lzeMenit   = Objednavky::lzeObjednat($vybrany);
$csrf       = htmlspecialchars(Auth::csrfToken());

?>

<section class="mb-10">
    <h1 class="text-4xl md:text-5xl">Tvé objednávky</h1>
</section>

<article class="grid gap-8 md:grid-cols-2 md:items-start">
    <!-- kalendář -->
    <div class="card bg-white">
        <div class="mb-4 flex items-center justify-between">
            <a href="?mesic=<?= $predchozi ?>&den=<?= $vybrany ?>" class="btn btn-soft size-10 border-2 border-cream-dark p-0" aria-label="Předchozí měsíc">←</a>
            <h2 class="text-2xl"><?= $mesiceCz[$prvniDen->format('n') - 1] ?> <?= $prvniDen->format('Y') ?></h2>
            <a href="?mesic=<?= $dalsi ?>&den=<?= $vybrany ?>" class="btn btn-soft size-10 border-2 border-cream-dark p-0" aria-label="Další měsíc">→</a>
        </div>

        <div class="grid grid-cols-7 gap-1.5 text-center">
            <?php foreach ($dnyCzZkrat as $i => $zkratka) : ?>
                <div class="pb-1 text-sm font-bold <?= $i >= 5 ? 'text-ink-soft/60' : 'text-ink-soft' ?>"><?= $zkratka ?></div>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $prazdnaPole; $i++) : ?>
                <div></div>
            <?php endfor; ?>

            <?php for ($d = 1; $d <= $pocetDni; $d++) :
                $datum    = $prvniDen->format('Y-m-') . sprintf('%02d', $d);
                $jeVybrany = $datum === $vybrany;
                $jeDnes    = $datum === $dnes;
                $jeVikend  = ($prazdnaPole + $d - 1) % 7 >= 5;
                $maMenu    = isset($dnySMenu[$datum]);
                $maVybrano = isset($dnyVybrano[$datum]);

                $tridy = match (true) {
                    $jeVybrany => 'bg-tangerine-dark text-white shadow-[0_3px_0_0_#b85d22]',
                    $maMenu    => 'bg-peach hover:bg-tangerine/60',
                    $jeVikend  => 'text-ink-soft/50 hover:bg-cream-dark',
                    default    => 'hover:bg-cream-dark',
                };
                if ($jeDnes && !$jeVybrany) {
                    $tridy .= ' ring-2 ring-tangerine-dark ring-inset';
                }
            ?>
                <a href="?den=<?= $datum ?>"
                   class="relative grid aspect-square place-items-center rounded-2xl font-display text-lg font-semibold transition <?= $tridy ?>"
                   <?= $jeVybrany ? 'aria-current="date"' : '' ?>>
                    <?= $d ?>
                    <?php if (!$maVybrano && $maMenu) : ?>
                        <span class="absolute bottom-1.5 size-1.5 rounded-full <?= $jeVybrany ? 'bg-white' : 'bg-tangerine-dark' ?>" aria-hidden="true"></span>
                    <?php endif; ?>
                </a>
            <?php endfor; ?>
        </div>

        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-sm text-ink-soft">
            <span class="flex items-center gap-1.5"><span class="size-3 rounded-full ring-2 ring-tangerine-dark ring-inset"></span> dnes</span>
            <span class="flex items-center gap-1.5"><span class="size-3 rounded-full bg-peach"></span> vaří se</span>
            <a href="?den=<?= $dnes ?>" class="ml-auto font-semibold text-tangerine-dark hover:underline">Zpět na dnešek</a>
        </div>
    </div>

    <!-- objednávky na vybraný den -->
    <div class="card">
        <h2 class="text-2xl">
            <?= ucfirst($dnyCz[$vybranyDen->format('N') - 1]) ?> <?= $vybranyDen->format('j. n. Y') ?>
        </h2>

        <?php if (isset($dnySMenu[$vybrany])) : ?>
            <!-- info o uzávěrce -->
            <?php if ($lzeMenit) : ?>
                <p class="mt-2 text-sm text-ink-soft">
                    <span aria-hidden="true">⏰</span>
                    Objednat nebo zrušit můžeš do <strong class="text-ink"><?= $dnyCz[$uzaverka->format('N') - 1] ?> <?= $uzaverka->format('j. n. G:i') ?></strong>
                </p>
            <?php else : ?>
                <p class="mt-3 rounded-2xl bg-cream-dark px-4 py-2.5 text-sm font-semibold">
                    <span aria-hidden="true">🔒</span>
                    Objednávky na tento den jsou uzavřené (uzávěrka byla <?= $uzaverka->format('j. n. G:i') ?>).
                </p>
            <?php endif; ?>

            <div class="mt-5 flex flex-col gap-4">
                <?php foreach ($dnesniMenu as $m) :
                    $jeObjednane = $objednaneJidloId == $m['jidlo_id'];
                ?>
                    <div class="rounded-3xl border-2 p-5 transition
                                <?= $jeObjednane ? 'border-tangerine-dark bg-peach/60' : 'border-cream-dark bg-white' ?>
                                <?= !$lzeMenit && !$jeObjednane ? 'opacity-60' : '' ?>">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <?php if ($jeObjednane) : ?>
                                    <span class="chip mb-2 bg-tangerine-dark text-white">✓ Objednáno</span>
                                <?php endif; ?>
                                <h3 class="text-xl leading-tight"><?= htmlspecialchars($m['nazev']) ?></h3>
                            </div>
                            <span class="chip shrink-0 bg-mint font-display text-base"><?= htmlspecialchars($m['cena']) ?> Kč</span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="/Jidlo/<?= (int) $m['jidlo_id'] ?>" class="btn btn-soft border-2 border-cream-dark py-2 text-sm">
                                Detail
                            </a>

                            <?php if ($lzeMenit && $jeObjednane) : ?>
                                <form method="post" action="/Zrusit">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="datum" value="<?= $vybrany ?>">
                                    <button type="submit" class="btn border-2 border-rose bg-rose/40 py-2 text-sm hover:bg-rose">
                                        ✕ Zrušit objednávku
                                    </button>
                                </form>
                            <?php elseif ($lzeMenit) : ?>
                                <form method="post" action="/Objednat">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="datum" value="<?= $vybrany ?>">
                                    <input type="hidden" name="jidlo_id" value="<?= (int) $m['jidlo_id'] ?>">
                                    <button type="submit" class="btn btn-primary py-2 text-sm">
                                        <?= $objednaneJidloId ? 'Změnit na tohle' : 'Objednat' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="mt-4 text-ink-soft">V tento den nevaříme <span aria-hidden="true">😕</span></p>
        <?php endif; ?>
    </div>
</article>
