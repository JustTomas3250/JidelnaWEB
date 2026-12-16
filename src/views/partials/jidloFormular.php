<?php
/** @var array|null $jidlo */

/**
 * Okno s formulářem jídla – „Přidat jídlo“ (Jidla.php) i „Upravit jídlo“ (Jidlo.php).
 * Očekává $jidlo (null = nové jídlo). Limity odpovídají JidloController::nactiFormular().
 */

use App\Core\JidloHelper;

$nove = empty($jidlo);
?>
<dialog id="dialog-jidlo" class="dialog dialog-wide">
    <form method="post" action="<?= $nove ? '/PridatJidlo' : '/UpravitJidlo' ?>" enctype="multipart/form-data" class="flex flex-col gap-4 p-7">
        <?= csrf() ?>
        <?php if (!$nove) : ?>
            <input type="hidden" name="jidlo_id" value="<?= (int) $jidlo['id'] ?>">
        <?php endif; ?>

        <h3 class="text-center text-2xl"><?= $nove ? 'Přidat nové jídlo' : 'Upravit jídlo' ?></h3>

        <label class="field">
            <span>Název *</span>
            <input type="text" name="nazev" required maxlength="50" class="input" placeholder="Svíčková na smetaně"
                   value="<?= e($jidlo['nazev'] ?? '') ?>">
        </label>

        <label class="field">
            <span>Typ *</span>
            <select name="typ" required class="input cursor-pointer">
                <option value="" disabled <?= $nove ? 'selected' : '' ?>>Vyberte typ…</option>
                <?php foreach (array_slice(JidloHelper::TYPY, 1) as $typ => $popisek) : ?>
                    <option value="<?= e($typ) ?>" <?= ($jidlo['typ'] ?? '') === $typ ? 'selected' : '' ?>><?= $popisek ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="field">
            <span>Cena (Kč) *</span>
            <input type="number" name="cena" required min="1" max="999" step="1" class="input" placeholder="45"
                   value="<?= e($jidlo['cena'] ?? '') ?>">
        </label>

        <label class="field">
            <span>Popis</span>
            <textarea name="popis" maxlength="255" rows="2" class="input"><?= e($jidlo['popis'] ?? '') ?></textarea>
        </label>

        <label class="field">
            <span>Alergeny</span>
            <input type="text" name="alergeny" maxlength="50" class="input" placeholder="1, 3, 7"
                   pattern="\s*([1-9]|1[0-4])\s*(,\s*([1-9]|1[0-4])\s*)*" title="Čísla 1–14 oddělená čárkou"
                   value="<?= e($jidlo['alergeny'] ?? '') ?>">
        </label>

        <label class="field">
            <span><?= $nove ? 'Fotka' : 'Nová fotka' ?> <span class="font-normal text-ink-soft">(nepovinné, JPG / PNG / WEBP)</span></span>
            <input type="file" name="fotka" accept="image/jpeg,image/png,image/webp" class="input-file">
        </label>

        <div class="mt-2 flex gap-3">
            <button type="button" data-zavrit class="btn btn-soft flex-1">Zrušit</button>
            <button type="submit" class="btn btn-primary flex-1"><?= $nove ? 'Přidat' : 'Uložit' ?></button>
        </div>
    </form>
</dialog>
