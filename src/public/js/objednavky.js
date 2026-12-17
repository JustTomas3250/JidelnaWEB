// AJAX pro objednání a zrušení oběda (formuláře s data-ajax na stránce Objednávky)
(() => {
    const CASTI = ['kalendar', 'menu-dne', 'zprava'];

    document.addEventListener('submit', async e => {
        const form = e.target;
        if (!form.matches('form[data-ajax]')) return;
        e.preventDefault();

        const tlacitko = form.querySelector('button[type="submit"]');
        tlacitko.disabled = true;

        try {
            const odpoved = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const stranka = new DOMParser().parseFromString(await odpoved.text(), 'text/html');

            // přesměrováno jinam (např. vypršelo přihlášení) → otevřít tu stránku normálně
            if (!odpoved.ok || CASTI.some(id => !stranka.getElementById(id))) {
                location.href = odpoved.url;
                return;
            }

            CASTI.forEach(id => document.getElementById(id).replaceWith(stranka.getElementById(id)));
        } catch {
            form.submit();  // bez spojení nebo při chybě odeslat postaru
        }
    });
})();
