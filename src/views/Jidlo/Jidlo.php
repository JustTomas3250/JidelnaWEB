<?php /** @var array $data */
$jidlo = $data['jidlo'];
?>
<a href="/Jidla" class="btn btn-soft mb-6 border-2 border-cream-dark text-sm">← Zpět na jídelníček</a>

<article class="grid gap-8 md:grid-cols-2 md:items-start">
    <div class="rounded-blob bg-peach p-3 rotate-[-1.5deg]">
        <img src="<?= htmlspecialchars($jidlo['img']) ?>" alt="<?= htmlspecialchars($jidlo['nazev']) ?>"
             class="aspect-4/3 w-full rounded-3xl object-cover">
    </div>

    <div class="card">
        <?php if (!empty($jidlo['typ'])) : ?>
            <span class="chip bg-lemon"><?= htmlspecialchars($jidlo['typ']) ?></span>
        <?php endif; ?>

        <h1 class="mt-3 text-4xl"><?= htmlspecialchars($jidlo['nazev']) ?></h1>

        <?php if (!empty($jidlo['popis'])) : ?>
            <p class="mt-3 text-lg text-ink-soft"><?= htmlspecialchars($jidlo['popis']) ?></p>
        <?php endif; ?>

        <?php if (!empty($jidlo['alergeny'])) : ?>
            <h2 class="mt-6 text-lg">Alergeny</h2>
            <div class="mt-2 flex flex-wrap gap-2">
                <?php foreach (array_filter(array_map('trim', explode(',', $jidlo['alergeny']))) as $alergen) : ?>
                    <span class="grid size-9 place-items-center rounded-full bg-rose font-bold"><?= htmlspecialchars($alergen) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</article>
