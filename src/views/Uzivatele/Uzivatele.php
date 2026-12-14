<?php /** @var array $data */

use App\Core\Auth;

$uzivatel = Auth::user();
$prava = $uzivatel['opravneni'];

$csrf = htmlspecialchars(Auth::csrfToken());

$uzivatele = $data['uzivatele'];
$typ = $data['typ'];

$upravy = $typ != 3 || $prava == 4;

?>

<section class="mb-10">
    <h1 class="text-4xl md:text-5xl">Seznam uživatelů</h1>
</section>

<?php if (!empty($data['zprava'])) : ?>
    <p class="mx-auto mb-4 w-full max-w-5xl rounded-2xl bg-mint px-4 py-3 font-semibold" role="status">
        ✅ <?= htmlspecialchars($data['zprava']) ?>
    </p>
<?php endif ?>

<div class="mx-auto mb-4 flex w-full max-w-5xl">
    <nav class="inline-flex gap-1 rounded-full border-2 border-cream-dark bg-white/80 p-1 shadow-[0_3px_0_0_var(--color-cream-dark)]">
        <a href="/Uzivatele/stravnici" aria-pressed="<?= $typ == 1 ? 'true' : 'false' ?>"
           class="rounded-full px-5 py-2 font-display font-semibold text-ink-soft transition hover:bg-peach/50 hover:text-ink
                  aria-pressed:bg-tangerine aria-pressed:text-white aria-pressed:shadow-[0_3px_0_0_var(--color-tangerine-dark)]">
            🍽️ strávníci
        </a>
        <a href="/Uzivatele/kuchari" aria-pressed="<?= $typ == 2 ? 'true' : 'false' ?>"
           class="rounded-full px-5 py-2 font-display font-semibold text-ink-soft transition hover:bg-peach/50 hover:text-ink
                  aria-pressed:bg-tangerine aria-pressed:text-white aria-pressed:shadow-[0_3px_0_0_var(--color-tangerine-dark)]">
            👩‍🍳 kuchaři
        </a>
        <a href="/Uzivatele/admini" aria-pressed="<?= $typ == 3 ? 'true' : 'false' ?>"
           class="rounded-full px-5 py-2 font-display font-semibold text-ink-soft transition hover:bg-peach/50 hover:text-ink
                  aria-pressed:bg-tangerine aria-pressed:text-white aria-pressed:shadow-[0_3px_0_0_var(--color-tangerine-dark)]">
            👤 admini
        </a>
    </nav>
</div>

<table class="card m-auto w-full max-w-5xl border-separate border-spacing-x-0 border-spacing-y-1.5 p-4 text-left
              [&_th]:border-b-2 [&_th]:border-cream-dark [&_th]:px-4 [&_th]:pb-3 [&_th]:font-display [&_th]:text-sm [&_th]:font-semibold [&_th]:uppercase [&_th]:tracking-wide [&_th]:text-ink-soft">
    <thead>
        <th>jméno</th>
        <th>e-mail</th>
        <?php if ($typ == 1) : ?>
            <th>velikost porce</th>
            <th>stav konta</th>
        <?php endif ?>
        <?php if ($upravy) : ?>
            <th>akce</th>
        <?php endif ?>
    </thead>
    <tbody class="[&_tr]:transition-colors [&_tr]:bg-cream/70 [&_tr:nth-child(even)]:bg-cream-dark/45 [&_tr:hover]:bg-peach/60
                  [&_td]:px-4 [&_td]:py-3 [&_td]:text-ink
                  [&_td:first-child]:rounded-l-2xl [&_td:first-child]:font-semibold [&_td:last-child]:rounded-r-2xl
                  [&_td:nth-child(2)]:text-ink-soft [&_td:nth-child(4)]:font-semibold [&_td:nth-child(4)]:tabular-nums">
        <?php foreach ($uzivatele as $u) : ?>
            <tr>
                <td id="jmeno_<?= $u['id'] ?>"><?= $u['jmeno'] ?></td>
                <td id="email_<?= $u['id'] ?>"><?= $u['email'] ?></td>
                <?php if ($typ == 1) : ?>
                    <td id="porce_<?= $u['id'] ?>"><?= $u['velikost_porce'] ?></td>
                    <td><?= $u['stav_konta'] ?></td>
                <?php endif ?>
                <?php if ($upravy) : ?>
                    <td class="whitespace-nowrap">
                        <button data-user="<?= $u['id'] ?>" class="btn btn-soft border-2 border-cream-dark py-2 text-sm">
                            Upravit
                        </button>
                        <button type="button" data-reset="<?= $u['id'] ?>" data-jmeno="<?= htmlspecialchars($u['jmeno']) ?>"
                                class="btn border-2 border-rose bg-rose/40 py-2 text-sm hover:bg-rose">
                            🔑 Resetovat heslo
                        </button>
                    </td>
                <?php endif ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?php if ($upravy) : ?>
    <button type="button" data-pridat
            class="group flex w-full max-w-5xl m-auto mt-3 cursor-pointer items-center justify-center gap-3 rounded-3xl border-2 border-dashed border-tangerine bg-peach/30 p-5
                    font-display text-lg font-semibold text-tangerine-dark transition hover:border-solid hover:border-tangerine-dark hover:bg-peach/60 active:translate-y-0.5">
        <span class="grid size-9 place-items-center rounded-full bg-tangerine-dark text-2xl leading-none text-white shadow-[0_3px_0_0_#b85d22]">+</span>
        Přidat nového uživatele
    </button>
<?php endif ?>

<dialog id="dialog-user"
        class="m-auto w-[min(40rem,calc(100%-2rem))] overflow-hidden rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
    <form method="post" id="dialogForm" class="flex flex-col items-center p-7 text-center">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="uzivatel_id" id="uzivatel_id">

        <h3 id="dialogNadpis" class="mt-4 text-2xl"></h3>

        <label class="flex w-full gap-2 items-center mt-2">
            <span class="w-40 shrink-0 whitespace-nowrap text-left font-semibold">Jméno a příjmení*:</span>
            <input id="input_jmeno" type="text" class="input" name="jmeno" required autofocus placeholder="Jan Novák"/>
        </label>

        <label class="flex w-full gap-2 items-center mt-2">
            <span class="w-40 shrink-0 whitespace-nowrap text-left font-semibold">E-mail*:</span>
            <input id="input_email" type="text" class="input" name="email" required placeholder="novak@students.skola.cz"/>
        </label>

        <?php if ($typ == 1) : ?>
            <label class="flex w-full gap-2 items-center mt-2">
                <span class="w-40 shrink-0 whitespace-nowrap text-left font-semibold">Velikost porce*:</span>
                <input id="input_porce" type="number" class="input" name="porce" required min="1" max="3" step="1"/>
            </label>
        <?php endif ?>

        <label class="flex w-full gap-2 items-center mt-2">
            <span class="w-40 shrink-0 whitespace-nowrap text-left font-semibold">Oprávnění*:</span>
            <select id="input_prava" class="input cursor-pointer" name="prava" required>
                <option value="1">🍽️ Strávník</option>
                <option value="2">👩‍🍳 Kuchař</option>
                <?php if ($prava == 4) : ?>
                    <option value="3">👤 Admin</option>
                <?php endif ?>
            </select>
        </label>
            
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

<!-- potvrzení resetu hesla -->
<dialog id="dialog-reset"
        class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-blob border-2 border-cream-dark bg-cream p-0 text-ink shadow-2xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm">
    <form method="post" action="/ResetovatHeslo" class="flex flex-col items-center p-7 text-center">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="uzivatel_id" id="reset_id">

        <span class="grid size-16 place-items-center rounded-full bg-rose text-3xl" aria-hidden="true">🔑</span>
        <h3 class="mt-4 text-2xl">Resetovat heslo?</h3>
        <p class="mt-2 text-ink-soft">
            Opravdu si přejete obnovit heslo uživatele <strong id="reset_jmeno" class="text-ink"></strong> na výchozí?
            Při dalším přihlášení si ho bude muset změnit.
        </p>

        <div class="mt-6 flex w-full gap-3">
            <button type="button" data-reset-zavrit class="btn btn-soft flex-1 border-2 border-cream-dark" autofocus>Ne, nechat</button>
            <button type="submit" class="btn flex-1 bg-[#d9534f] text-white shadow-[0_4px_0_0_#a33b37] hover:bg-[#c9433f] active:shadow-none">Ano, resetovat</button>
        </div>
    </form>
</dialog>

<script>
(() => {
    // reset hesla
    const dReset = document.getElementById('dialog-reset');
    document.querySelectorAll('[data-reset]').forEach(b => b.addEventListener('click', () => {
        document.getElementById('reset_id').value = b.dataset.reset;
        document.getElementById('reset_jmeno').textContent = '„' + b.dataset.jmeno + '“';
        dReset.showModal();
    }));
    document.querySelector('[data-reset-zavrit]').addEventListener('click', () => dReset.close());

    document.querySelectorAll('[data-user]').forEach(u => u.addEventListener('click', () => {
        let id = u.dataset.user
        let typ = <?= $typ ?>

        document.getElementById('input_jmeno').value = document.getElementById('input_jmeno').placeholder = document.getElementById(`jmeno_${id}`).textContent;
        document.getElementById('input_email').value = document.getElementById('input_email').placeholder = document.getElementById(`email_${id}`).textContent;
        if (typ == 1)
            document.getElementById('input_porce').value = document.getElementById(`porce_${id}`).textContent;
        document.getElementById('input_prava').value = typ

        document.getElementById('dialogForm').action = '/UpravitUzivatele';
        document.getElementById('dialogNadpis').textContent = 'Úprava uživatele'
        document.getElementById('uzivatel_id').value = id;

        document.getElementById('dialog-user').showModal();
    }));

    document.querySelector('[dialog-zavrit]').addEventListener('click', () => {
        document.getElementById('dialog-user').close();
    });

    document.getElementById('submitDialog').addEventListener('click', () => {
        const form = document.getElementById('dialogForm');
        if (!form.reportValidity()) return;

        let error = document.getElementById('dialog_error');
        error.textContent = '';

        let jmeno = document.getElementById('input_jmeno').value;
        let email = document.getElementById('input_email').value;
        let prava = Number(document.getElementById('input_prava').value);

        if (jmeno.length > 100) {
            error.textContent = 'Jméno je moc dlouhé (může být max. 100 znaků)';
            return;
        }
        if (email.length > 100) {
            error.textContent = 'E-mail je moc dlouhý (může být max. 255 znaků)';
            return;
        }

        if (!Number.isInteger(prava) || prava < 1 || prava > <?= $prava == 4 ? 3 : 2 ?>) {
            error.textContent = `Prosím zadejte platná práva`;
            return;
        }

        if (<?= $typ ?> == 1) {
            let porce = Number(document.getElementById('input_porce').value);
            if (!Number.isInteger(porce) || porce < 1 || porce > 3) {
                error.textContent = `Prosím zadejte platnou velikost porce`;
                return;
            }
        }

        form.submit();
    })

    //pridani uzivatele

    document.querySelectorAll('[data-pridat]').forEach(u => u.addEventListener('click', () => {
        let typ = <?= $typ ?>

        document.getElementById('input_jmeno').value = null;
        document.getElementById('input_jmeno').placeholder = 'Jan Novák';
        document.getElementById('input_email').value = null;
        document.getElementById('input_email').placeholder = 'novak@students.skola.cz';

        document.getElementById('input_prava').value = typ

        document.getElementById('dialogForm').action = '/PridatUzivatele';
        document.getElementById('dialogNadpis').textContent = 'Přidat uživatele'

        document.getElementById('dialog-user').showModal();
    }));
})();
</script>