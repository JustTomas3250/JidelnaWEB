<?php
/**
 * Vyhledávací pole + filtr podle typu jídla (stránka Jídla a okno „Přidat jídlo do menu“).
 * Logiku obstarává /js/hledaniJidel.js – musí být uvnitř prvku s atributem data-hledani-jidel.
 * $autofocus = true → pole dostane fokus při otevření okna.
 */

use App\Core\JidloHelper;
?>
<div class="flex flex-col gap-3">
    <label class="relative">
        <span class="sr-only">Hledat jídlo</span>
        <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2" aria-hidden="true">🔍</span>
        <input type="search" data-hledani-vstup autocomplete="off" <?= !empty($autofocus) ? 'autofocus' : '' ?>
               placeholder="Hledat… (např. „cocka“ najde i Čočku)"
               class="input pl-11">
    </label>

    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtr podle typu">
        <?php foreach (JidloHelper::TYPY as $typ => $popisek) : ?>
            <button type="button" data-typ="<?= e($typ) ?>" aria-pressed="<?= $typ === '' ? 'true' : 'false' ?>"
                    class="chip cursor-pointer border-2 border-cream-dark bg-white transition hover:border-tangerine
                           aria-pressed:border-tangerine-dark aria-pressed:bg-tangerine-dark aria-pressed:text-white">
                <?= $popisek ?>
            </button>
        <?php endforeach; ?>

        <span data-hledani-pocet class="ml-auto text-sm text-ink-soft" aria-live="polite"></span>
    </div>
</div>
