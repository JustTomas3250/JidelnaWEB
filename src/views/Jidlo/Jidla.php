<?php /** @var array $data */

use App\Core\JidloHelper;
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
        <div class="card mb-8 bg-white/90 p-5">
            <?php require __DIR__ . '/../partials/hledaniJidel.php'; ?>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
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
