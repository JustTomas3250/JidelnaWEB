<?php
/** @var array $uzivatele    uživatelé na zvolené záložce */
/** @var int   $typ          oprávnění zvolené záložky (1 strávníci, 2 kuchaři, 3 admini) */
/** @var bool  $muzeUpravovat */

use App\Core\Auth;
use App\Models\Uzivatel;

$zalozky = [1 => ['stravnici', '🍽️ strávníci'], 2 => ['kuchari', '👩‍🍳 kuchaři'], 3 => ['admini', '👤 admini']];
$jsouStravnici = $typ == 1;
?>

<div class="mx-auto w-full max-w-5xl">
    <section class="mb-10">
        <h1 class="text-4xl md:text-5xl">Seznam uživatelů</h1>
    </section>

    <nav class="mb-4 inline-flex gap-1 rounded-full border-2 border-cream-dark bg-white/80 p-1 shadow-[0_3px_0_0_var(--color-cream-dark)]">
        <?php foreach ($zalozky as $cislo => [$url, $popisek]) : ?>
            <a href="/Uzivatele/<?= $url ?>" class="tab" <?= $typ == $cislo ? 'aria-current="page"' : '' ?>><?= $popisek ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="card overflow-x-auto p-4">
        <table class="w-full border-separate border-spacing-x-0 border-spacing-y-1.5 text-left
                      [&_th]:border-b-2 [&_th]:border-cream-dark [&_th]:px-4 [&_th]:pb-3 [&_th]:font-display [&_th]:text-sm [&_th]:font-semibold [&_th]:uppercase [&_th]:tracking-wide [&_th]:text-ink-soft">
            <thead>
                <tr>
                    <th>jméno</th>
                    <th>e-mail</th>
                    <?php if ($jsouStravnici) : ?>
                        <th>velikost porce</th>
                    <?php endif ?>
                    <?php if ($muzeUpravovat) : ?>
                        <th>akce</th>
                    <?php endif ?>
                </tr>
            </thead>
            <tbody class="[&_tr]:bg-cream/70 [&_tr]:transition-colors [&_tr:nth-child(even)]:bg-cream-dark/45 [&_tr:hover]:bg-peach/60
                          [&_td]:px-4 [&_td]:py-3 [&_td:first-child]:rounded-l-2xl [&_td:first-child]:font-semibold [&_td:last-child]:rounded-r-2xl">
                <?php foreach ($uzivatele as $u) : ?>
                    <tr>
                        <td><?= e($u['jmeno']) ?></td>
                        <td class="text-ink-soft"><?= e($u['email']) ?></td>
                        <?php if ($jsouStravnici) : ?>
                            <td><?= Uzivatel::PORCE[$u['velikost_porce']] ?? '?' ?></td>
                        <?php endif ?>
                        <?php if ($muzeUpravovat) : ?>
                            <td class="whitespace-nowrap">
                                <!-- data-uzivatel předvyplní okno úprav (viz skript dole) -->
                                <button type="button" class="btn btn-soft py-2 text-sm"
                                        data-uzivatel="<?= e(json_encode(['id' => $u['id'], 'jmeno' => $u['jmeno'], 'email' => $u['email'], 'porce' => $u['velikost_porce']])) ?>">
                                    Upravit
                                </button>
                                <form method="post" action="/ResetovatHeslo" class="inline"
                                      data-potvrdit="Resetovat heslo?" data-popis="Heslo uživatele <?= e($u['jmeno']) ?> se nastaví na výchozí a při dalším přihlášení si ho bude muset změnit.">
                                    <?= csrf() ?>
                                    <input type="hidden" name="uzivatel_id" value="<?= (int) $u['id'] ?>">
                                    <button type="submit" class="btn btn-danger-soft py-2 text-sm">🔑 Resetovat heslo</button>
                                </form>
                            </td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

        <?php if (!$uzivatele) : ?>
            <p class="py-4 text-center text-ink-soft">Zatím tu nikdo není.</p>
        <?php endif; ?>
    </div>

    <?php if ($muzeUpravovat) : ?>
        <button type="button" data-otevrit="dialog-uzivatel" data-novy class="btn-add mt-3">Přidat nového uživatele</button>
    <?php endif ?>
</div>

<?php if ($muzeUpravovat) : ?>
    <!-- jedno okno pro přidání i úpravu; limity odpovídají UzivateleController::nactiFormular() -->
    <dialog id="dialog-uzivatel" class="dialog dialog-wide">
        <form method="post" class="flex flex-col gap-4 p-7">
            <?= csrf() ?>
            <input type="hidden" name="uzivatel_id">

            <h3 class="text-center text-2xl"></h3>

            <label class="field">
                <span>Jméno a příjmení *</span>
                <input type="text" name="jmeno" required maxlength="100" class="input" placeholder="Jan Novák">
            </label>

            <label class="field">
                <span>E-mail *</span>
                <input type="email" name="email" required maxlength="255" class="input" placeholder="novak@students.skola.cz">
            </label>

            <?php if ($jsouStravnici) : ?>
                <label class="field">
                    <span>Velikost porce *</span>
                    <select name="porce" required class="input cursor-pointer">
                        <?php foreach (Uzivatel::PORCE as $cislo => $popisek) : ?>
                            <option value="<?= $cislo ?>"><?= $popisek ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif ?>

            <label class="field">
                <span>Oprávnění *</span>
                <select name="prava" required class="input cursor-pointer">
                    <option value="1">🍽️ Strávník</option>
                    <option value="2">👩‍🍳 Kuchař</option>
                    <?php if (Auth::getAuthNum() == 4) : ?>
                        <option value="3">👤 Admin</option>
                    <?php endif ?>
                </select>
            </label>

            <div class="mt-2 flex gap-3">
                <button type="button" data-zavrit class="btn btn-soft flex-1">Zrušit</button>
                <button type="submit" class="btn btn-primary flex-1">Uložit</button>
            </div>
        </form>
    </dialog>

    <script>
    // naplní okno: tlačítko „Přidat“ ho vyprázdní, tlačítko „Upravit“ předvyplní údaji z data-uzivatel
    (() => {
        const dialog = document.getElementById('dialog-uzivatel');
        const form = dialog.querySelector('form');

        function otevri(u) {
            form.reset();
            form.action = u ? '/UpravitUzivatele' : '/PridatUzivatele';
            dialog.querySelector('h3').textContent = u ? 'Úprava uživatele' : 'Přidat uživatele';
            form.uzivatel_id.value = u?.id ?? '';
            form.jmeno.value = u?.jmeno ?? '';
            form.email.value = u?.email ?? '';
            if (form.porce) form.porce.value = u?.porce ?? 3;
            form.prava.value = <?= (int) $typ ?>;
        }

        document.querySelector('[data-novy]').addEventListener('click', () => otevri(null));
        document.querySelectorAll('[data-uzivatel]').forEach(b => b.addEventListener('click', () => {
            otevri(JSON.parse(b.dataset.uzivatel));
            dialog.showModal();
        }));
    })();
    </script>
<?php endif; ?>
