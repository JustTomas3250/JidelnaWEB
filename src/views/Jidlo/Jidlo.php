<?php
/** @var array $jidlo */

use App\Core\Auth;
use App\Core\JidloHelper;

$fotka = JidloHelper::fotka($jidlo['img']);
$alergeny = JidloHelper::alergeny($jidlo['alergeny']);
?>

<article class="grid gap-8 md:grid-cols-2 md:items-start">
    <div class="rotate-[-1.5deg] rounded-blob bg-peach p-3">
        <img src="<?= e($fotka) ?>" alt="<?= e($jidlo['nazev']) ?>" class="aspect-4/3 w-full rounded-3xl object-cover">
    </div>

    <div>
        <div class="card">
            <span class="chip <?= JidloHelper::barvaTypu($jidlo['typ']) ?>"><?= e($jidlo['typ']) ?></span>

            <h1 class="mt-3 text-4xl"><?= e($jidlo['nazev']) ?></h1>

            <?php if ($jidlo['popis']) : ?>
                <p class="mt-3 text-lg text-ink-soft"><?= e($jidlo['popis']) ?></p>
            <?php endif; ?>

            <?php if ($alergeny) : ?>
                <h2 class="mt-6 text-lg">Alergeny</h2>
                <div class="mt-2 flex flex-wrap gap-2">
                    <?php foreach ($alergeny as $alergen) : ?>
                        <span class="grid size-9 place-items-center rounded-full bg-rose font-bold"><?= e($alergen) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (Auth::jeKuchar()) : ?>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="button" data-otevrit="dialog-jidlo" class="btn btn-primary">✒️ Upravit jídlo</button>

                <?php if ($fotka !== '/data/jidla/default.png') : ?>
                    <form method="post" action="/SmazatFotku" data-potvrdit="Smazat fotku?" data-popis="Fotka jídla bude navždy smazána.">
                        <?= csrf() ?>
                        <input type="hidden" name="jidlo_id" value="<?= (int) $jidlo['id'] ?>">
                        <button type="submit" class="btn btn-danger-soft">🖼️ Smazat fotku</button>
                    </form>
                <?php endif; ?>

                <form method="post" action="/SmazatJidlo" data-potvrdit="Smazat jídlo?" data-popis="Jídlo „<?= e($jidlo['nazev']) ?>“ bude navždy smazáno.">
                    <?= csrf() ?>
                    <input type="hidden" name="jidlo_id" value="<?= (int) $jidlo['id'] ?>">
                    <button type="submit" class="btn btn-danger-soft">🗑️ Smazat jídlo</button>
                </form>
            </div>

            <?php require __DIR__ . '/../partials/jidloFormular.php'; ?>
        <?php endif; ?>
    </div>
</article>
