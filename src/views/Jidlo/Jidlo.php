<?php /** @var array $data */

use App\Core\Auth;

$jidlo = $data['jidlo'];
$uzivatel = Auth::user();

$csrf = htmlspecialchars(Auth::csrfToken());

$jeKucharka = $uzivatel['opravneni'] == 2 || $uzivatel['opravneni'] == 3;

$maImg = $jidlo['img'] != '/data/jidla/default.png';
?>

<article class="grid gap-8 md:grid-cols-2 md:items-start">
    <div class="rounded-blob bg-peach p-3 rotate-[-1.5deg] text-right">
        <img src="<?= $jidlo['img'] ?>" alt="<?= $jidlo['nazev'] ?>" class="aspect-4/3 w-full rounded-3xl object-cover">

        <?php if ($jeKucharka) : ?>
            <button type="button"
                    class="btn p-2 mt-2 text-sm bg-black/5 hover:bg-black/15"
                    id="newPhoto">
                ✒️ nová fotka
            </button>
            <button type="button" <?= !$maImg ? 'disabled' : '' ?>
                    class="btn p-2 mt-2 text-sm border-2 border-rose bg-rose/40 hover:bg-rose disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-rose/40"
                    id="deletePhoto">
                🗑️ smazat fotku
            </button>
        <?php endif ?>
    </div>

    <div>
        <div class="card">
            <?php if (!empty($jidlo['typ'])) : ?>
                <span class="chip bg-lemon"><?= $jidlo['typ'] ?></span>
            <?php endif ?>
            <?php if ($jeKucharka) : ?>
                <button type="button"
                        class="btn p-2 text-sm bg-black/5 hover:bg-black/15"
                        data-text="Změnit typ jídla"
                        data-type="typ"
                        data-value="<?= $jidlo['typ'] ?>">
                    ✒️ upravit typ
                </button>
            <?php endif ?>
    
            <h1 class="mt-3 text-4xl">
                <?= $jidlo['nazev'] ?>
    
                <?php if ($jeKucharka) : ?>
                    <button type="button"
                            class="btn p-2 text-sm bg-black/5 hover:bg-black/15"
                            data-text="Změnit název jídla"
                            data-type="nazev"
                            data-value="<?= $jidlo['nazev'] ?>">
                        ✒️ upravit název
                    </button>
                <?php endif ?>
            </h1>
    
            <?php if (!empty($jidlo['popis']) || $jeKucharka) : ?>
                <p class="mt-3 text-lg text-ink-soft">
                    <?= $jidlo['popis'] ?>
    
                    <?php if ($jeKucharka) : ?>
                        <button type="button"
                                class="btn p-2 text-sm text-black bg-black/5 hover:bg-black/15"
                                data-text="Změnit popis jídla"
                                data-type="popis"
                                data-value="<?= $jidlo['popis'] ?>">
                            ✒️ upravit popis
                        </button>
                    <?php endif ?>
                </p>
            <?php endif; ?>
    
            <?php if (!empty($jidlo['alergeny']) || $jeKucharka) : ?>
                <h2 class="mt-6 text-lg">Alergeny</h2>
                <div class="mt-2 flex flex-wrap gap-2">
                    <?php foreach (array_filter(array_map('trim', explode(',', $jidlo['alergeny']))) as $alergen) : ?>
                        <span class="grid size-9 place-items-center rounded-full bg-rose font-bold"><?= $alergen ?></span>
                    <?php endforeach; ?>
                    <?php if ($jeKucharka) : ?>
                        <button type="button"
                                class="btn p-2 text-sm bg-black/5 hover:bg-black/15"
                                data-text="Změnit alergeny jídla"
                                data-type="alergeny"
                                data-value="<?= $jidlo['alergeny'] ?>">
                            ✒️ upravit alergeny
                        </button>
                    <?php endif ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($jeKucharka) : ?>
            <button type="button" id="smazat-jidlo"
                    class="btn mt-6 w-full border-2 border-rose bg-rose/40 py-3 hover:bg-rose">
                🗑️ Smazat jídlo
            </button>
        <?php endif ?>
    </div>
</article>

<?php if ($jeKucharka) : ?>
    <!--úprava textů-->
    <dialog id="dialog"
            class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" action="/ZmenitText" class="flex flex-col items-center p-7 text-center">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="jidlo_id" value="<?= $jidlo['id'] ?>">
            <input type="hidden" name="zmenit_text" id="zmenit_text">

            <span class="grid size-16 place-items-center rounded-full bg-lemon text-3xl" aria-hidden="true">✒️</span>
            <h3 id="dialog-text" class="mt-4 text-2xl"></h3>

            <input type="text" class="input mt-3" require autofocus name="input_text" id="dialog_input">

            <p id="dialog_error" class="mt-2 text-red-600"></p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" dialog-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark">Zrušit</button>
                <button type="submit" id="dialog_submit" 
                    class="btn flex-1 bg-green-600 text-white shadow-[0_4px_0_0_#378542] hover:bg-[#189729] active:shadow-none disabled:bg-gray-500 disabled:shadow-[0_4px_0_0_#676767]">
                    Potvrdit
                </button>
            </div>
        </form>
    </dialog>

    <!--změna fotky-->
    <dialog id="dialog_fotka"
            class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" action="/ZmenitFotku" enctype="multipart/form-data" class="flex flex-col items-center p-7 text-center">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="jidlo_id" value="<?= $jidlo['id'] ?>">

            <span class="grid size-16 place-items-center rounded-full bg-lemon text-3xl" aria-hidden="true">✒️</span>
            <h3 id="dialog-text" class="mt-4 text-2xl">Vyberte novou fotku</h3>

            <input type="file" name="fotka" accept="image/jpeg,image/png,image/webp,image/jpg" id="foto"
                class="mt-5 block w-full cursor-pointer rounded-2xl border-2 border-dashed border-tangerine/60 bg-white/70 p-2 text-sm text-ink-soft transition
                       hover:border-tangerine hover:bg-peach/30
                       focus:outline-none focus-visible:ring-4 focus-visible:ring-tangerine/30
                       file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-tangerine file:px-4 file:py-2
                       file:font-display file:font-semibold file:text-white file:shadow-[0_3px_0_0_var(--color-tangerine-dark)]
                       file:transition hover:file:bg-tangerine-dark active:file:translate-y-0.5 active:file:shadow-none"/>

            <p id="dialog_error_foto" class="mt-2 text-red-600"></p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" dialog-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark">Zrušit</button>
                <button type="submit" id="dialog_submit_foto" disabled
                    class="btn flex-1 bg-green-600 text-white shadow-[0_4px_0_0_#378542] hover:bg-[#189729] active:shadow-none disabled:bg-gray-500 disabled:shadow-[0_4px_0_0_#676767]">
                    Potvrdit
                </button>
            </div>
        </form>
    </dialog>

    <!--smazání fotky-->
    <dialog id="dialog-smazat"
            class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
        <form method="post" id="smazat-form" class="flex flex-col items-center p-7 text-center">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="jidlo_id" value="<?= $jidlo['id'] ?>">

            <span class="grid size-16 place-items-center rounded-full bg-rose text-3xl" aria-hidden="true">🗑️</span>
            <h3 id="smazat-nadpis" class="mt-4 text-2xl"></h3>
            <p id="smazat-popis" class="mt-2 text-ink-soft"></p>

            <div class="mt-6 flex w-full gap-3">
                <button type="button" dialog-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark" autofocus>Ne, nechat</button>
                <button type="submit"
                    class="btn flex-1 bg-[#d9534f] text-white shadow-[0_4px_0_0_#a33b37] hover:bg-[#c9433f] active:shadow-none">
                    Ano, smazat
                </button>
            </div>
        </form>
    </dialog>

    <script>
    (() => {
        //úprava textů
        document.querySelectorAll('dialog').forEach(dialog => {
            dialog.querySelectorAll('[dialog-zavrit]').forEach(b => b.addEventListener('click', () => dialog.close()));
        });

        const dialog = document.getElementById('dialog');
        document.querySelectorAll('[data-type]').forEach(b => b.addEventListener('click', () => {
            document.getElementById('dialog-text').textContent = b.dataset.text;
            document.getElementById('zmenit_text').value = b.dataset.type;
            document.getElementById('dialog_input').value = b.dataset.value;
            dialog.showModal();
        }));

        document.getElementById('dialog_input').addEventListener('input', (e) => {
            let val = e.target.value + '';
            let type = document.getElementById('zmenit_text').value;

            disableSubmit(false, '');

            if (type == 'nazev') checkBounds(true, 50, val, 'Název');
            else if (type == 'typ') checkBounds(true, 15, val, 'Typ');
            else if (type == 'popis') checkBounds(false, 255, val, 'Popis');
            else if (type == 'alergeny') {
                if (checkBounds(false, 50, val, 'Seznam alergenů')) return;

                if (val == '') return;

                let alergeny = val.split(',');
                let duplicity = [];
                for (let i = 0; i < alergeny.length; i++) {
                    let a = Number(alergeny[i].trim());

                    if (!/^-?\d+$/.test(alergeny[i].trim()) || !Number.isInteger(a) || a < 1 || a > 14 || duplicity.includes(a)) {
                        disableSubmit(true, `Neplatné alergeny`);
                        break;
                    }

                    duplicity.push(a);
                }
            }
        });

        function checkBounds(NotEmpty, max, val, text) {
            if (val.length > max) {
                disableSubmit(true, `${text} může být maximálně ${max} charakterů dlouhý`);
                return true;
            }
            if (NotEmpty && val.length == 0) {
                disableSubmit(true, `${text} nesmí být prázdný`);
                return true;
            }
            return false;
        }

        function disableSubmit(val, error) {
            document.getElementById('dialog_submit').disabled = val;
            document.getElementById('dialog_error').textContent = error;
        }

        // změnit fotku
        document.getElementById('newPhoto').addEventListener('click', () => {
            document.getElementById('dialog_fotka').showModal();
        });

        document.getElementById('foto').addEventListener('input', (e) => {
            let val = e.target.value;

            if (val == '') {
                disableSubmitFoto(true, 'vyberte prosím soubor');
                return;
            }

            let koncovky = val.split('.');
            let koncovka = koncovky[koncovky.length - 1];

            if (!['jpg', 'jpeg', 'webp', 'png'].includes(koncovka)) {
                disableSubmitFoto(true, 'vyberte prosím obrázek s koncovkou .jpg, .jpeg, .webp, .png');
                return;
            }

            disableSubmitFoto(false, '');
        })

        function disableSubmitFoto(val, error) {
            document.getElementById('dialog_submit_foto').disabled = val;
            document.getElementById('dialog_error_foto').textContent = error;
        }

        // smazat fotku

        document.getElementById('deletePhoto').addEventListener('click', () => {
            document.getElementById('smazat-nadpis').textContent = "Smazat fotku?";
            document.getElementById('smazat-popis').textContent = "Opravdu si přejete tuto fotku navždy smazat?";
            document.getElementById('smazat-form').action = "/SmazatFotku";
            document.getElementById('dialog-smazat').showModal();
        });

        // smazat celé jídlo

        document.getElementById('smazat-jidlo').addEventListener('click', () => {
            document.getElementById('smazat-nadpis').textContent = "Smazat jídlo?";
            document.getElementById('smazat-popis').innerHTML = "Opravdu si přejete smazat celé jídlo <b><?= $jidlo['nazev'] ?></b>?";
            document.getElementById('smazat-form').action = "/SmazatJidlo";
            document.getElementById('dialog-smazat').showModal();
        });
    })();
    </script>
<?php endif ?>