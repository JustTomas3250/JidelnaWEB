<?php /** @var array $data */

use App\Core\Auth;
use App\Core\JidloHelper;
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

$jeKucharka = $uzivatel['opravneni'] == 2;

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

        <!-- info o uzávěrce (u kuchařky jen když už je den uzavřený nebo se vaří) -->
        <?php if (isset($dnySMenu[$vybrany]) || $jeKucharka) : ?>
            <?php if ($lzeMenit) : ?>
                <p class="mt-2 text-sm text-ink-soft">
                    <span aria-hidden="true">⏰</span>
                    <?= $jeKucharka ? 'Menu můžeš upravovat do' : 'Objednat nebo zrušit můžeš do' ?>
                    <strong class="text-ink"><?= $dnyCz[$uzaverka->format('N') - 1] ?> <?= $uzaverka->format('j. n. G:i') ?></strong>
                </p>
            <?php else : ?>
                <p class="mt-3 rounded-2xl bg-cream-dark px-4 py-2.5 text-sm font-semibold">
                    <span aria-hidden="true">🔒</span>
                    <?= $jeKucharka ? 'Menu na tento den už nejde měnit' : 'Objednávky na tento den jsou uzavřené' ?>
                    (uzávěrka byla <?= $uzaverka->format('j. n. G:i') ?>)
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($dnySMenu[$vybrany]) || ($jeKucharka && $lzeMenit)) : ?>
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
                                <?php if ($jeKucharka) : ?>
                                    <p class="mt-1 text-sm text-ink-soft">
                                        <span aria-hidden="true">🧾</span>
                                        <?= $m['pocet_objednavek'] > 0 ? 'Objednáno ' . (int) $m['pocet_objednavek'] . '×' : 'Zatím bez objednávek' ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <span class="chip shrink-0 bg-mint font-display text-base"><?= htmlspecialchars($m['cena']) ?> Kč</span>
                        </div>

                        <!-- stravnici objednavky -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="/Jidlo/<?= (int) $m['jidlo_id'] ?>" class="btn btn-soft border-2 border-cream-dark py-2 text-sm">
                                Detail
                            </a>

                            <?php if ($uzivatel['opravneni'] == 1) :
                                  if ($lzeMenit && $jeObjednane) : ?>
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
                                <?php endif ?>
                            <?php elseif ($jeKucharka && $lzeMenit) : ?>
                                <!-- smazání z menu – otevře potvrzovací okno -->
                                <button type="button"
                                        class="btn border-2 border-rose bg-rose/40 py-2 text-sm hover:bg-rose disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-rose/40"
                                        data-smazat="<?= (int) $m['jidlo_id'] ?>"
                                        data-nazev="<?= htmlspecialchars($m['nazev']) ?>"
                                        <?php if ($m['pocet_objednavek'] > 0) : ?>
                                            disabled title="Nejde smazat – jídlo už si někdo objednal"
                                        <?php endif; ?>>
                                    🗑️ Smazat z menu
                                </button>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($dnesniMenu)) : ?>
                    <p class="text-ink-soft">Na tento den zatím není nic v menu.</p>
                <?php endif; ?>

                <?php if ($jeKucharka && $lzeMenit) : ?>
                    <!-- přidání jídla – otevře okno s výběrem -->
                    <button type="button" data-otevrit="dialog-pridat"
                            class="group flex w-full cursor-pointer items-center justify-center gap-3 rounded-3xl border-2 border-dashed border-tangerine bg-peach/30 p-5
                                   font-display text-lg font-semibold text-tangerine-dark transition hover:border-solid hover:border-tangerine-dark hover:bg-peach/60 active:translate-y-0.5">
                        <span class="grid size-9 place-items-center rounded-full bg-tangerine-dark text-2xl leading-none text-white shadow-[0_3px_0_0_#b85d22]">+</span>
                        Přidat jídlo do menu
                    </button>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <p class="mt-4 text-ink-soft">V tento den nevaříme <span aria-hidden="true">😕</span></p>
        <?php endif; ?>
    </div>
</article>

<?php if ($jeKucharka && $lzeMenit) : ?>
    <!-- ===== Okno: přidat jídlo do menu ===== -->
    <dialog id="dialog-pridat" aria-labelledby="pridat-nadpis"
            class="m-auto w-[min(40rem,calc(100%-2rem))] overflow-hidden rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" action="/Pridat" class="flex max-h-[85vh] flex-col" data-hledani-jidel>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="datum" value="<?= $vybrany ?>">

            <!-- hlavička -->
            <div class="flex items-start justify-between gap-4 bg-tangerine px-6 pt-5 pb-4">
                <div>
                    <h3 id="pridat-nadpis" class="text-2xl">Přidat jídlo do menu</h3>
                    <p class="text-sm text-ink/80"><?= $dnyCz[$vybranyDen->format('N') - 1] ?> <?= $vybranyDen->format('j. n. Y') ?></p>
                </div>
                <button type="button" data-zavrit class="btn btn-soft size-9 p-0 text-lg" aria-label="Zavřít">✕</button>
            </div>

            <!-- hledání + filtr podle typu (sdílené se stránkou Jídla) -->
            <div class="border-b-2 border-cream-dark px-6 py-4">
                <?php require __DIR__ . '/../partials/hledaniJidel.php'; ?>
            </div>

            <!-- seznam jídel -->
            <ul class="flex-1 space-y-2 overflow-y-auto px-6 py-4">
                <?php foreach ($data['jidla'] as $j) :
                    $vMenu = (bool) $j['v_menu'];
                    $info  = JidloHelper::naposledy($j['naposledy'], $vybrany);
                ?>
                    <li data-hledat="<?= htmlspecialchars($j['nazev'] . ' ' . $j['typ'] . ' ' . $j['popis']) ?>" data-typ="<?= htmlspecialchars($j['typ']) ?>">
                        <label class="flex items-center gap-3 rounded-2xl border-2 border-cream-dark bg-white px-4 py-3 transition
                                      has-checked:border-tangerine-dark has-checked:bg-peach/60
                                      <?= $vMenu ? 'cursor-not-allowed opacity-50' : 'cursor-pointer hover:border-tangerine' ?>">
                            <input type="checkbox" name="jidla[]" value="<?= (int) $j['id'] ?>"
                                   class="size-5 shrink-0 accent-tangerine-dark" <?= $vMenu ? 'disabled' : '' ?>>

                            <span class="min-w-0 flex-1">
                                <span class="block font-display text-lg leading-tight font-semibold"><?= htmlspecialchars($j['nazev']) ?></span>
                                <span class="mt-0.5 block text-xs <?= !$vMenu && $info['nedavno'] ? 'font-semibold text-tangerine-dark' : 'text-ink-soft' ?>">
                                    <?= $vMenu ? '✓ Už je v menu' : $info['text'] ?>
                                </span>
                            </span>

                            <span class="chip shrink-0 <?= JidloHelper::barvaTypu($j['typ']) ?>"><?= htmlspecialchars($j['typ']) ?></span>
                            <span class="w-14 shrink-0 text-right font-display font-semibold"><?= htmlspecialchars($j['cena']) ?> Kč</span>
                        </label>
                    </li>
                <?php endforeach; ?>
                <li data-hledani-prazdne hidden class="py-8 text-center text-ink-soft">Nic takového nemáme <span aria-hidden="true">🤷</span></li>
            </ul>

            <!-- patička -->
            <div class="flex flex-wrap items-center gap-3 border-t-2 border-cream-dark bg-white/60 px-6 py-4">
                <span id="pridat-pocet" class="text-sm text-ink-soft">Vyber jedno nebo víc jídel</span>
                <div class="ml-auto flex gap-2">
                    <button type="button" data-zavrit class="btn btn-soft border-2 border-cream-dark py-2">Zrušit</button>
                    <button type="submit" id="pridat-odeslat" disabled
                            class="btn btn-primary py-2 disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none">
                        Přidat do menu
                    </button>
                </div>
            </div>
        </form>
    </dialog>

    <!-- ===== Okno: potvrzení smazání ===== -->
    <dialog id="dialog-smazat" aria-labelledby="smazat-nadpis"
            class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" action="/Smazat" class="flex flex-col items-center p-7 text-center">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="datum" value="<?= $vybrany ?>">
            <input type="hidden" name="jidlo_id" id="smazat-jidlo-id">

            <span class="grid size-16 place-items-center rounded-full bg-rose text-3xl" aria-hidden="true">🗑️</span>
            <h3 id="smazat-nadpis" class="mt-4 text-2xl">Smazat z menu?</h3>
            <p class="mt-2 text-ink-soft">
                Opravdu si přejete položku <strong id="smazat-nazev" class="text-ink"></strong> z menu smazat?
            </p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" data-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark" autofocus>Ne, nechat</button>
                <button type="submit" class="btn flex-1 bg-[#d9534f] text-white shadow-[0_4px_0_0_#a33b37] hover:bg-[#c9433f] active:shadow-none">Ano, smazat</button>
            </div>
        </form>
    </dialog>

    <script src="/js/hledaniJidel.js"></script>
    <script>
    (() => {
        // zavírání: tlačítka „Zrušit / ✕“ a kliknutí mimo okno
        document.querySelectorAll('dialog').forEach(dialog => {
            dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
            dialog.querySelectorAll('[data-zavrit]').forEach(b => b.addEventListener('click', () => dialog.close()));
        });

        // --- smazání ---
        const dSmazat = document.getElementById('dialog-smazat');
        document.querySelectorAll('[data-smazat]').forEach(b => b.addEventListener('click', () => {
            document.getElementById('smazat-jidlo-id').value = b.dataset.smazat;
            document.getElementById('smazat-nazev').textContent = '„' + b.dataset.nazev + '“';
            dSmazat.showModal();
        }));

        // --- přidání (hledání a filtry obstarává /js/hledaniJidel.js) ---
        const dPridat  = document.getElementById('dialog-pridat');
        const hledat   = dPridat.querySelector('[data-hledani-vstup]');
        const pocet    = document.getElementById('pridat-pocet');
        const odeslat  = document.getElementById('pridat-odeslat');

        // počet zaškrtnutých jídel v patičce okna
        function aktualizujPocet() {
            const n = dPridat.querySelectorAll('input[name="jidla[]"]:checked').length;
            const tvar = n === 1 ? 'jídlo' : (n >= 2 && n <= 4 ? 'jídla' : 'jídel');
            pocet.textContent = n ? `Vybráno ${n} ${tvar}` : 'Vyber jedno nebo víc jídel';
            odeslat.disabled = n === 0;
        }

        dPridat.addEventListener('change', aktualizujPocet);

        document.querySelector('[data-otevrit="dialog-pridat"]').addEventListener('click', () => {
            dPridat.showModal();
            hledat.focus();
        });
    })();
    </script>
<?php endif; ?>
