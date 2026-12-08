(() => {
    // bez diakritiky a velkých písmen: „Čočka“ → „cocka“
    const normalizuj = s => s.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();

    function initHledaniJidel(koren) {
        const vstup    = koren.querySelector('[data-hledani-vstup]');
        const typy     = [...koren.querySelectorAll('button[data-typ]')];
        const polozky  = [...koren.querySelectorAll('[data-hledat]')];
        const prazdne  = koren.querySelector('[data-hledani-prazdne]');
        const pocet    = koren.querySelector('[data-hledani-pocet]');
        let vybranyTyp = '';

        polozky.forEach(p => p.dataset.hledat = normalizuj(p.dataset.hledat));

        function filtruj() {
            const slova = normalizuj(vstup.value).split(/\s+/).filter(Boolean);
            let viditelne = 0;

            polozky.forEach(p => {
                const ok = (!vybranyTyp || p.dataset.typ === vybranyTyp)
                        && slova.every(s => p.dataset.hledat.includes(s));
                p.hidden = !ok;
                if (ok) viditelne++;
            });

            if (prazdne) prazdne.hidden = viditelne > 0;
            if (pocet) {
                const n = polozky.length;
                const tvar = n === 1 ? 'jídlo' : (n >= 2 && n <= 4 ? 'jídla' : 'jídel');
                pocet.textContent = viditelne === n ? `${n} ${tvar}` : `Zobrazeno ${viditelne} z ${n}`;
            }
        }

        vstup.addEventListener('input', filtruj);

        // Enter: zaškrtne první nalezenou položku s checkboxem (a neodešle formulář)
        vstup.addEventListener('keydown', e => {
            if (e.key !== 'Enter') return;
            e.preventDefault();

            const prvni = polozky
                .filter(p => !p.hidden)
                .map(p => p.querySelector('input[type="checkbox"]'))
                .find(ch => ch && !ch.disabled && !ch.checked);

            if (prvni) {
                prvni.checked = true;
                prvni.dispatchEvent(new Event('change', { bubbles: true }));
                vstup.value = '';
                filtruj();
            }
        });

        typy.forEach(b => b.addEventListener('click', () => {
            vybranyTyp = b.dataset.typ;
            typy.forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
            filtruj();
        }));

        filtruj();
    }

    document.querySelectorAll('[data-hledani-jidel]').forEach(initHledaniJidel);
})();
