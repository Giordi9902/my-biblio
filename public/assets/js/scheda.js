// Scheda del libro: aggiunta di una copia (UC-08).
'use strict';

document.getElementById('form-copia')?.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const form = ev.currentTarget;
    const r = await api(`/api/libri/${form.dataset.libro}/copie`, 'POST', datiForm(form));
    if (r.ok) {
        location.reload();
        return;
    }
    document.getElementById('copia-errore').textContent =
        Object.values(r.dati.campi ?? {}).join(' ') || r.dati.errore;
});
