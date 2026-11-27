// UC-10 Gestire gli utenti.
'use strict';

async function caricaUtenti() {
    const r = await api('/api/admin/utenti');
    document.querySelector('#utenti tbody').innerHTML = (r.dati.dati ?? []).map((u) => `
        <tr data-id="${u.id}">
            <td>${esc(u.numero_tessera)}</td>
            <td>${esc(u.cognome)} ${esc(u.nome)}</td>
            <td>${esc(u.email)}</td>
            <td><select class="form-select form-select-sm" data-campo="ruolo" aria-label="Ruolo">
                <option value="base" ${u.ruolo === 'base' ? 'selected' : ''}>Lettore</option>
                <option value="admin" ${u.ruolo === 'admin' ? 'selected' : ''}>Amministratore</option></select></td>
            <td><input class="form-check-input" type="checkbox" data-campo="attivo" aria-label="Attivo" ${Number(u.attivo) ? 'checked' : ''}></td>
            <td class="text-end"><button class="btn btn-sm btn-outline-secondary" data-link>Manda il link</button></td>
        </tr>`).join('');
}

document.querySelector('#utenti').addEventListener('change', async (ev) => {
    const riga = ev.target.closest('tr');
    const corpo = { ruolo: riga.querySelector('[data-campo=ruolo]').value,
        attivo: riga.querySelector('[data-campo=attivo]').checked };
    const r = await api(`/api/admin/utenti/${riga.dataset.id}`, 'POST', corpo);
    if (!r.ok) { alert(r.dati.errore); caricaUtenti(); }
});

document.querySelector('#utenti').addEventListener('click', async (ev) => {
    if (!ev.target.matches('[data-link]')) return;
    const r = await api(`/api/admin/utenti/${ev.target.closest('tr').dataset.id}/link`, 'POST', {});
    alert(r.ok ? 'Link inviato.' : r.dati.errore);
});

document.getElementById('nuovo-utente').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const esito = document.getElementById('u-esito');
    const r = await api('/api/admin/utenti', 'POST', datiForm(ev.currentTarget));
    esito.className = 'col-12 small ' + (r.ok ? 'text-success' : 'text-danger');
    esito.textContent = r.ok ? 'Utente creato: ha ricevuto il link per scegliere la password.' : r.dati.errore;
    if (r.ok) { ev.currentTarget.reset(); caricaUtenti(); }
});

caricaUtenti();
