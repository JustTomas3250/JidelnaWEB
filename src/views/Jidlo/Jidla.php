<?php /** @var array $data */

// pastelové barvy karet se střídají dokola
$barvy = [
    's masem' => 'bg-peach',
    'bezmasé' => 'bg-mint',
    'sladké' => 'bg-rose',
    'other' => 'bg-lavender'
];
?>
<section class="mb-8">
    <h1 class="text-4xl md:text-5xl">Seznam jídel 🍲</h1>
    <p class="mt-2 text-ink-soft">Všechna jídla, která u nás vaříme.</p>
</section>

<?php if (empty($data['jidla'])) : ?>
    <div class="card text-center text-ink-soft">Zatím tu nejsou žádná jídla. <span aria-hidden="true">🥺</span></div>
<?php else : ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($data['jidla'] as $i => $jidlo) : ?>
            <?php 
                if (array_key_exists($jidlo['typ'], $barvy))
                    $barva = $barvy[$jidlo['typ']];
                else $barva = $barvy['other'];
            ?>

            <a href="/Jidlo/<?= (int) $jidlo['id'] ?>"
               class="group flex flex-col overflow-hidden rounded-blob border-2 border-cream-dark bg-white shadow-[0_6px_0_0_var(--color-cream-dark)] transition hover:-translate-y-1">
                <div class="<?= $barva ?> p-3 pb-0">
                    <img src="<?= htmlspecialchars($jidlo['img']) ?>" alt="<?= htmlspecialchars($jidlo['nazev']) ?>"
                         class="aspect-4/3 w-full rounded-t-3xl object-cover transition group-hover:scale-[1.02]">
                </div>

                <div class="flex flex-1 flex-col gap-3 p-5">
                    <?php if (!empty($jidlo['typ'])) : ?>
                        <span class="chip self-start <?= $barva ?>"><?= htmlspecialchars($jidlo['typ']) ?></span>
                    <?php endif; ?>

                    <h2 class="text-2xl leading-tight"><?= htmlspecialchars($jidlo['nazev']) ?></h2>

                    <?php if (!empty($jidlo['popis'])) : ?>
                        <p class="text-ink-soft"><?= htmlspecialchars($jidlo['popis']) ?></p>
                    <?php endif; ?>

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
<?php endif; ?>
