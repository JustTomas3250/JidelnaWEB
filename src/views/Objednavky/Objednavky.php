<?php
/** @var string $vybrany   vybraný den Y-m-d */
/** @var array $dnySMenu   dny, kdy se vaří */
/** @var array $dnesniMenu menu na vybraný den */
/** @var array $objednavky všechny objednávky uživatele */
/** @var array $jidla      všechna jídla (jen pro kuchaře) */

use App\Core\Auth;
use App\Core\JidloHelper;
use App\Models\Objednavky;

$jeStravnik = Auth::getAuthNum() == 1;
$jeKuchar   = Auth::jeKuchar();

$dnes       = date('Y-m-d');
$vybranyDen = new DateTimeImmutable($vybrany);

// zobrazený měsíc kalendáře: z ?mesic=Y-m, jinak měsíc vybraného dne
$mesicText = is_string($_GET['mesic'] ?? null) ? $_GET['mesic'] : '';
$mesic     = DateTimeImmutable::createFromFormat('!Y-m', $mesicText);
$prvniDen  = ($mesic && $mesic->format('Y-m') === $mesicText) ? $mesic : $vybranyDen->modify('first day of this month');

$mesiceCz   = ['leden', 'únor', 'březen', 'duben', 'květen', 'červen', 'červenec', 'srpen', 'září', 'říjen', 'listopad', 'prosinec'];
$dnyCz      = Objednavky::DNY;
$dnyCzZkrat = ['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'];

$pocetDni    = (int) $prvniDen->format('t');
$prazdnaPole = (int) $prvniDen->format('N') - 1;  // posun 1. dne měsíce na správný den v týdnu

$variSe     = array_flip($dnySMenu);
$objednanoV = array_column($objednavky, 'jidlo_id', 'datum');  // datum => id objednaného jídla
$objednaneJidloId = $objednanoV[$vybrany] ?? null;

$uzaverka = Objednavky::uzaverka($vybrany);
$lzeMenit = Objednavky::lzeObjednat($vybrany);

$nazevDne = fn ($d) => $dnyCz[$d->format('N') - 1] . ' ' . $d->format('j. n. Y');
?>

<section class="mb-10">
    <h1 class="text-4xl md:text-5xl"><?= $jeKuchar ? 'Menu' : 'Tvé objednávky' ?></h1>
</section>

<article class="grid gap-8 md:grid-cols-2 md:items-start">
    <!-- kalendář -->
    <div id="kalendar" class="card bg-white">
        <div class="mb-4 flex items-center justify-between">
            <a href="?mesic=<?= $prvniDen->modify('-1 month')->format('Y-m') ?>&den=<?= $vybrany ?>" class="btn btn-soft size-10 p-0" aria-label="Předchozí měsíc">←</a>
            <h2 class="text-2xl"><?= $mesiceCz[$prvniDen->format('n') - 1] ?> <?= $prvniDen->format('Y') ?></h2>
            <a href="?mesic=<?= $prvniDen->modify('+1 month')->format('Y-m') ?>&den=<?= $vybrany ?>" class="btn btn-soft size-10 p-0" aria-label="Další měsíc">→</a>
        </div>

        <div class="grid grid-cols-7 gap-1.5 text-center">
            <?php foreach ($dnyCzZkrat as $i => $zkratka) : ?>
                <div class="pb-1 text-sm font-bold <?= $i >= 5 ? 'text-ink-soft/60' : 'text-ink-soft' ?>"><?= $zkratka ?></div>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $prazdnaPole; $i++) : ?>
                <div></div>
            <?php endfor; ?>

            <?php for ($d = 1; $d <= $pocetDni; $d++) :
                $datum     = $prvniDen->format('Y-m-') . sprintf('%02d', $d);
                $jeVybrany = $datum === $vybrany;
                $maMenu    = isset($variSe[$datum]);

                $tridy = match (true) {
                    $jeVybrany                          => 'bg-tangerine-dark text-white shadow-[0_3px_0_0_#b85d22]',
                    $maMenu                             => 'bg-peach hover:bg-tangerine/60',
                    ($prazdnaPole + $d - 1) % 7 >= 5    => 'text-ink-soft/50 hover:bg-cream-dark',  // víkend
                    default                             => 'hover:bg-cream-dark',
                };
                if ($datum === $dnes && !$jeVybrany) {
                    $tridy .= ' ring-2 ring-tangerine-dark ring-inset';
                }
            ?>
                <a href="?den=<?= $datum ?>"
                   class="relative grid aspect-square place-items-center rounded-2xl font-display text-lg font-semibold transition <?= $tridy ?>"
                   <?= $jeVybrany ? 'aria-current="date"' : '' ?>>
                    <?= $d ?>
                    <?php if ($maMenu && !isset($objednanoV[$datum])) : ?>
                        <!-- tečka = vaří se, ale ještě nic objednáno -->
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

    <!-- menu na vybraný den -->
    <div id="menu-dne" class="card">
        <h2 class="text-2xl"><?= ucfirst($nazevDne($vybranyDen)) ?></h2>

        <!-- uzávěrka: strávník ji vidí jen u dnů, kdy se vaří -->
        <?php if ($dnesniMenu || $jeKuchar) : ?>
            <?php if ($lzeMenit) : ?>
                <p class="mt-2 text-sm text-ink-soft">
                    <span aria-hidden="true">⏰</span>
                    <?= $jeKuchar ? 'Menu můžeš upravovat do' : 'Objednat nebo zrušit můžeš do' ?>
                    <strong class="text-ink"><?= $dnyCz[$uzaverka->format('N') - 1] ?> <?= $uzaverka->format('j. n. G:i') ?></strong>
                </p>
            <?php else : ?>
                <p class="mt-3 rounded-2xl bg-cream-dark px-4 py-2.5 text-sm font-semibold">
                    <span aria-hidden="true">🔒</span>
                    <?= $jeKuchar ? 'Menu na tento den už nejde měnit' : 'Objednávky na tento den jsou uzavřené' ?>
                    (uzávěrka byla <?= $uzaverka->format('j. n. G:i') ?>)
                </p>
            <?php endif; ?>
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
                            <h3 class="text-xl leading-tight"><?= e($m['nazev']) ?></h3>
                            <?php if ($jeKuchar) : ?>
                                <p class="mt-1 text-sm text-ink-soft">
                                    <span aria-hidden="true">🧾</span>
                                    <?= $m['pocet_objednavek'] > 0 ? 'Objednáno ' . (int) $m['pocet_objednavek'] . '×' : 'Zatím bez objednávek' ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <?php if ($m['cena'] !== null) : ?>
                            <span class="chip shrink-0 bg-mint font-display text-base"><?= (int) $m['cena'] ?> Kč</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="/Jidlo/<?= (int) $m['jidlo_id'] ?>" class="btn btn-soft py-2 text-sm">Detail</a>

                        <?php if ($lzeMenit && $jeStravnik && $jeObjednane) : ?>
                            <form method="post" action="/Zrusit" data-ajax>
                                <?= csrf() ?>
                                <input type="hidden" name="datum" value="<?= $vybrany ?>">
                                <button type="submit" class="btn btn-danger-soft py-2 text-sm">✕ Zrušit objednávku</button>
                            </form>
                        <?php elseif ($lzeMenit && $jeStravnik) : ?>
                            <form method="post" action="/Objednat" data-ajax>
                                <?= csrf() ?>
                                <input type="hidden" name="datum" value="<?= $vybrany ?>">
                                <input type="hidden" name="jidlo_id" value="<?= (int) $m['jidlo_id'] ?>">
                                <button type="submit" class="btn btn-primary py-2 text-sm"><?= $objednaneJidloId ? 'Změnit na tohle' : 'Objednat' ?></button>
                            </form>
                        <?php elseif ($lzeMenit && $jeKuchar) : ?>
                            <form method="post" action="/Smazat" data-potvrdit="Smazat z menu?" data-popis="Jídlo „<?= e($m['nazev']) ?>“ se v tento den nebude vařit.">
                                <?= csrf() ?>
                                <input type="hidden" name="datum" value="<?= $vybrany ?>">
                                <input type="hidden" name="jidlo_id" value="<?= (int) $m['jidlo_id'] ?>">
                                <button type="submit" class="btn btn-danger-soft py-2 text-sm"
                                    <?= $m['pocet_objednavek'] > 0 ? 'disabled title="Nejde smazat – jídlo už si někdo objednal"' : '' ?>>
                                    🗑️ Smazat z menu
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$dnesniMenu) : ?>
                <p class="text-ink-soft">V tento den nevaříme. <span aria-hidden="true">😕</span></p>
            <?php endif; ?>

            <?php if ($jeKuchar && $lzeMenit) : ?>
                <button type="button" data-otevrit="dialog-pridat" class="btn-add">Přidat jídlo do menu</button>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php if ($jeStravnik) : ?>
    <script src="/js/objednavky.js" defer></script>
<?php endif; ?>

<?php if ($jeKuchar && $lzeMenit) : ?>
    <dialog id="dialog-pridat" class="dialog dialog-wide" aria-labelledby="pridat-nadpis">
        <form method="post" action="/Pridat" class="flex max-h-[85vh] flex-col" data-hledani-jidel>
            <?= csrf() ?>
            <input type="hidden" name="datum" value="<?= $vybrany ?>">

            <div class="flex items-start justify-between gap-4 bg-tangerine px-6 pt-5 pb-4">
                <div>
                    <h3 id="pridat-nadpis" class="text-2xl">Přidat jídlo do menu</h3>
                    <p class="text-sm text-ink/80"><?= $nazevDne($vybranyDen) ?></p>
                </div>
                <button type="button" data-zavrit class="btn btn-soft size-9 p-0 text-lg" aria-label="Zavřít">✕</button>
            </div>

            <div class="border-b-2 border-cream-dark px-6 py-4">
                <?php $autofocus = true; require __DIR__ . '/../partials/hledaniJidel.php'; ?>
            </div>

            <ul class="flex-1 space-y-2 overflow-y-auto px-6 py-4">
                <?php foreach ($jidla as $j) :
                    $vMenu = (bool) $j['v_menu'];
                    $info  = JidloHelper::naposledy($j['naposledy'], $vybrany);
                ?>
                    <li data-hledat="<?= e($j['nazev'] . ' ' . $j['typ'] . ' ' . $j['popis']) ?>" data-typ="<?= e($j['typ']) ?>">
                        <label class="flex items-center gap-3 rounded-2xl border-2 border-cream-dark bg-white px-4 py-3 transition
                                      has-checked:border-tangerine-dark has-checked:bg-peach/60
                                      <?= $vMenu ? 'cursor-not-allowed opacity-50' : 'cursor-pointer hover:border-tangerine' ?>">
                            <input type="checkbox" name="jidla[]" value="<?= (int) $j['id'] ?>"
                                   class="size-5 shrink-0 accent-tangerine-dark" <?= $vMenu ? 'disabled' : '' ?>>

                            <span class="min-w-0 flex-1">
                                <span class="block font-display text-lg leading-tight font-semibold"><?= e($j['nazev']) ?></span>
                                <span class="mt-0.5 block text-xs <?= !$vMenu && $info['nedavno'] ? 'font-semibold text-tangerine-dark' : 'text-ink-soft' ?>">
                                    <?= $vMenu ? '✓ Už je v menu' : $info['text'] ?>
                                </span>
                            </span>

                            <span class="chip shrink-0 <?= JidloHelper::barvaTypu($j['typ']) ?>"><?= e($j['typ']) ?></span>
                            <?php if ($j['cena'] !== null) : ?>
                                <span class="w-14 shrink-0 text-right font-display font-semibold"><?= (int) $j['cena'] ?> Kč</span>
                            <?php endif; ?>
                        </label>
                    </li>
                <?php endforeach; ?>
                <li data-hledani-prazdne hidden class="py-8 text-center text-ink-soft">Nic takového nemáme <span aria-hidden="true">🤷</span></li>
            </ul>

            <div class="flex flex-wrap items-center gap-3 border-t-2 border-cream-dark bg-white/60 px-6 py-4">
                <span id="pridat-pocet" class="text-sm text-ink-soft">Vyber jedno nebo víc jídel</span>
                <div class="ml-auto flex gap-2">
                    <button type="button" data-zavrit class="btn btn-soft py-2">Zrušit</button>
                    <button type="submit" id="pridat-odeslat" disabled class="btn btn-primary py-2">Přidat do menu</button>
                </div>
            </div>
        </form>
    </dialog>

    <script src="/js/hledaniJidel.js"></script>
    <script>
    // počet zaškrtnutých jídel v patičce okna; bez výběru nejde odeslat
    document.getElementById('dialog-pridat').addEventListener('change', e => {
        const n = e.currentTarget.querySelectorAll('input[name="jidla[]"]:checked').length;
        const tvar = n === 1 ? 'jídlo' : (n <= 4 ? 'jídla' : 'jídel');
        document.getElementById('pridat-pocet').textContent = n ? `Vybráno ${n} ${tvar}` : 'Vyber jedno nebo víc jídel';
        document.getElementById('pridat-odeslat').disabled = n === 0;
    });
    </script>
<?php endif; ?>
