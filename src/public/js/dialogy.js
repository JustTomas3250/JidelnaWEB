// Společné ovládání oken (<dialog>) na všech stránkách:
//   data-otevrit="id"   tlačítko otevře <dialog id="id">
//   data-zavrit         tlačítko zavře okno, ve kterém je (zavírá i klik na pozadí a Esc)
//   <form data-potvrdit="Otázka?" data-popis="…">   před odesláním se zeptá ve sdíleném okně #dialog-potvrdit
(() => {
    document.addEventListener('click', e => {
        const otevrit = e.target.closest('[data-otevrit]');
        if (otevrit) document.getElementById(otevrit.dataset.otevrit).showModal();

        if (e.target.closest('[data-zavrit]')) e.target.closest('dialog').close();

        // klik na ztmavené pozadí trefí přímo <dialog>, klik do obsahu trefí jeho potomka
        if (e.target.tagName === 'DIALOG') e.target.close();
    });

    const potvrzeni = document.getElementById('dialog-potvrdit');
    if (!potvrzeni) return;
    let formular = null;

    document.addEventListener('submit', e => {
        if (!e.target.dataset.potvrdit) return;
        e.preventDefault();
        formular = e.target;
        potvrzeni.querySelector('h3').textContent = formular.dataset.potvrdit;
        potvrzeni.querySelector('p').textContent = formular.dataset.popis ?? '';
        potvrzeni.showModal();
    });

    // form.submit() už nevyvolá událost submit, takže se potvrzení neotevře znovu
    potvrzeni.querySelector('[data-potvrdit-ano]').addEventListener('click', () => formular.submit());
})();
