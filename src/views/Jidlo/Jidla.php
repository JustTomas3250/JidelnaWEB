<?php /** @var array $data */

use App\Core\Auth;
use App\Core\JidloHelper;

$uzivatel = Auth::user();

$csrf = htmlspecialchars(Auth::csrfToken());

$jeKucharka = $uzivatel['opravneni'] == 2 || $uzivatel['opravneni'] == 3;
?>
<section class="mb-8">
    <h1 class="text-4xl md:text-5xl">Seznam jídel 🍲</h1>
    <p class="mt-2 text-ink-soft">Všechna jídla, která u nás vaříme.</p>
</section>

<?php if (empty($data['jidla'])) : ?>
    <div class="card text-center text-ink-soft">Zatím tu nejsou žádná jídla. <span aria-hidden="true">🥺</span></div>
<?php else : ?>
    <div data-hledani-jidel>
        <!-- hledání + filtry (sdílené s oknem „Přidat jídlo do menu“) -->
        <div class="card mb-4 bg-white/90 p-5">
            <?php require __DIR__ . '/../partials/hledaniJidel.php'; ?>
        </div>

        <?php if ($jeKucharka) : ?>
            <button type="button" data-otevrit="dialog-pridat"
                    class="group flex w-full cursor-pointer items-center justify-center gap-3 rounded-3xl border-2 border-dashed border-tangerine bg-peach/30 p-5
                            font-display text-lg font-semibold text-tangerine-dark transition hover:border-solid hover:border-tangerine-dark hover:bg-peach/60 active:translate-y-0.5">
                <span class="grid size-9 place-items-center rounded-full bg-tangerine-dark text-2xl leading-none text-white shadow-[0_3px_0_0_#b85d22]">+</span>
                Přidat nové jídlo
            </button>
        <?php endif ?>

        <div class="grid mt-4 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($data['jidla'] as $jidlo) :
                $barva = JidloHelper::barvaTypu($jidlo['typ']);
                $info  = $jidlo['v_menu']
                    ? ['text' => '🍽️ Vaří se dnes', 'nedavno' => false]
                    : JidloHelper::naposledy($jidlo['naposledy'], $data['dnes']);
            ?>
                <a href="/Jidlo/<?= (int) $jidlo['id'] ?>"
                   data-hledat="<?= htmlspecialchars($jidlo['nazev'] . ' ' . $jidlo['typ'] . ' ' . $jidlo['popis']) ?>"
                   data-typ="<?= htmlspecialchars($jidlo['typ']) ?>"
                   class="group flex flex-col overflow-hidden rounded-blob border-2 border-cream-dark bg-white shadow-[0_6px_0_0_var(--color-cream-dark)] transition hover:-translate-y-1">
                    <div class="<?= $barva ?> relative p-3 pb-0">
                        <img src="<?= htmlspecialchars($jidlo['img']) ?>" alt="<?= htmlspecialchars($jidlo['nazev']) ?>"
                             class="aspect-4/3 w-full rounded-t-3xl object-cover transition group-hover:scale-[1.02]">
                        <?php if ($jidlo['v_menu']) : ?>
                            <span class="chip absolute top-5 left-5 bg-tangerine-dark text-white shadow">🍽️ Dnes se vaří</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-1 flex-col gap-3 p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <?php if (!empty($jidlo['typ'])) : ?>
                                <span class="chip <?= $barva ?>"><?= htmlspecialchars($jidlo['typ']) ?></span>
                            <?php endif; ?>
                            <?php if ($jidlo['cena'] !== null) : ?>
                                <span class="font-display text-lg font-semibold"><?= htmlspecialchars($jidlo['cena']) ?> Kč</span>
                            <?php endif; ?>
                        </div>

                        <h2 class="text-2xl leading-tight"><?= htmlspecialchars($jidlo['nazev']) ?></h2>

                        <?php if (!empty($jidlo['popis'])) : ?>
                            <p class="text-ink-soft"><?= htmlspecialchars($jidlo['popis']) ?></p>
                        <?php endif; ?>

                        <p class="text-xs <?= $info['nedavno'] ? 'font-semibold text-tangerine-dark' : 'text-ink-soft' ?>">
                            <?= $info['text'] ?>
                        </p>

                        <?php if (!empty($jidlo['alergeny'])) : ?>
                            <div class="mt-auto flex flex-wrap items-center gap-1.5 pt-2 text-sm">
                                <span class="text-ink-soft">Alergeny:</span>
                                <?php foreach (array_filter(array_map('trim', explode(',', $jidlo['alergeny']))) as $alergen) : ?>
                                    <span class="grid size-7 place-items-center rounded-full bg-cream-dark font-bold"><?= htmlspecialchars($alergen) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <p data-hledani-prazdne hidden class="card text-center text-ink-soft">
            Nic takového nemáme <span aria-hidden="true">🤷</span>
        </p>
    </div>

    <script src="/js/hledaniJidel.js"></script>
<?php endif; ?>

<?php if ($jeKucharka) : ?>
    <dialog id="dialog"
            class="m-auto w-[min(40rem,calc(100%-2rem))] overflow-hidden rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" action="/PridatJidlo" id="dialogForm" enctype="multipart/form-data" id="dialogForm" class="flex flex-col items-center p-7 text-center">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <h3 id="smazat-nadpis" class="mt-4 text-2xl">Přidání nového jídla</h3>

            <label class="flex w-full gap-2 items-center mt-2">
                <span class="font-semibold">Název*:</span>
                <input id="nazev" type="text" class="input" name="nazev" required autofocus placeholder="Svíčková na smetaně"/>
            </label>

            <label class="flex w-full gap-2 items-center mt-2">
                <span class="font-semibold">Typ*:</span>
                <input id="typ" type="text" class="input" name="typ" required placeholder="(s masem, bezmasé, sladké)"/>
            </label>

            <label class="flex w-full gap-2 items-center mt-2">
                <span class="font-semibold">Popis:</span>
                <input id="popis" type="text" class="input" name="popis" placeholder="(s masem, bezmasé, sladké)"/>
            </label>

            <label class="flex w-full gap-2 items-center mt-2">
                <span class="font-semibold">Alergeny:</span>
                <input id="alergeny" type="text" class="input" name="alergeny" placeholder="1,5,7"/>
            </label>

            <input id="fotka" type="file" name="fotka" accept="image/jpeg,image/png,image/webp,image/jpg"
                class="mt-5 block w-full cursor-pointer rounded-2xl border-2 border-dashed border-tangerine/60 bg-white/70 p-2 text-sm text-ink-soft transition
                       hover:border-tangerine hover:bg-peach/30
                       focus:outline-none focus-visible:ring-4 focus-visible:ring-tangerine/30
                       file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-tangerine file:px-4 file:py-2
                       file:font-display file:font-semibold file:text-white file:shadow-[0_3px_0_0_var(--color-tangerine-dark)]
                       file:transition hover:file:bg-tangerine-dark active:file:translate-y-0.5 active:file:shadow-none"/>
                
            <p id="dialog_error" class="mt-2 text-red-600"></p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" dialog-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark" autofocus>Zrušit</button>
                <button type="button" id="submitDialog"
                    class="btn flex-1 bg-green-600 text-white shadow-[0_4px_0_0_#378542] hover:bg-[#189729] active:shadow-none disabled:bg-gray-500 disabled:shadow-[0_4px_0_0_#676767]">
                    Přidat
                </button>
            </div>
        </form>
    </dialog>

    <script>
    (() => {
        document.querySelector('[data-otevrit]').addEventListener('click', () => {
            document.getElementById('dialog').showModal();
        })

        document.querySelector('[dialog-zavrit]').addEventListener('click', () => {
            dialog.close();
        })

        document.getElementById('submitDialog').addEventListener('click', () => {
            const form = document.getElementById('dialogForm');
            if (!form.reportValidity()) return;

            document.getElementById('dialog_error').textContent = '';

            if (checkBounds(50, 'nazev', 'Název') || checkBounds(15, 'typ', 'Typ') || 
                checkBounds(255, 'popis', 'Popis') || checkBounds(50, 'alergeny', 'Seznam alergenů'))
                return;

            let alergeny = document.getElementById('alergeny').value;

            if (alergeny != '') {
                alergeny = alergeny.split(',')
                let duplicity = [];
                for (let i = 0; i < alergeny.length; i++) {
                    let a = Number(alergeny[i].trim());
    
                    if (!/^-?\d+$/.test(alergeny[i].trim()) || !Number.isInteger(a) || a < 1 || a > 14 || duplicity.includes(a)) {
                        document.getElementById('dialog_error').textContent = `Prosím zadejte platné alergeny`;
                        return;
                    }
    
                    duplicity.push(a);
                }
            }

            let img = document.getElementById("fotka").value;
            if (img != '') {
                let koncovky = img.split('.');
                let koncovka = koncovky[koncovky.length - 1];
    
                if (!['jpg', 'jpeg', 'webp', 'png'].includes(koncovka)) {
                    document.getElementById('dialog_error').textContent =  'vyberte prosím obrázek s koncovkou .jpg, .jpeg, .webp, .png';
                    return;
                }
            }

            document.getElementById('dialogForm').submit();
        })

        function checkBounds(max, id, text) {
            val = document.getElementById(id).value.length;

            if (val > max) {
                document.getElementById('dialog_error').textContent = `${text} může být maximálně ${max} charakterů dlouhý`;
                return true;
            }

            return false;
        }
    })();
    </script>
<?php endif ?>