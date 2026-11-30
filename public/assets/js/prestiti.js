// Pagina dei prestiti per l'amministratore: UC-11, UC-12, UC-13, UC-14.
'use strict';

const formPrestito = document.getElementById('form-prestito');
const data = (d) => d ? new Date(d + 'T00:00:00').toLocaleDateString('it-IT') : '';
let copieTrovate = [];

async function caricaLettori() {
    const r = await api('/api/admin/prestiti/lettori');
    formPrestito.elements.utente_id.innerHTML = '<option value="">Scegli…</option>' +
        (r.dati.dati ?? []).map((u) => `<option value="${u.id}">${esc(u.cognome)} ${esc(u.nome)} (${esc(u.numero_tessera)})</option>`).join('');
}

document.getElementById('cerca-copia').addEventListener('input', async (ev) => {
    const testo = ev.target.value;
    const scelta = copieTrovate.find((c) => `${c.codice_inventario} · ${c.titolo}` === testo);
    formPrestito.elements.copia_id.value = scelta ? scelta.id : '';
    if (scelta || testo.length < 2) return;
    const r = await api('/api/admin/prestiti/copie?q=' + encodeURIComponent(testo));
    copieTrovate = r.dati.dati ?? [];
    document.getElementById('copie-trovate').innerHTML =
        copieTrovate.map((c) => `<option value="${esc(c.codice_inventario)} · ${esc(c.titolo)}"></option>`).join('');
});

formPrestito.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const esito = document.getElementById('esito-prestito');
    if (!formPrestito.elements.copia_id.value) {
        esito.className = 'small mt-2 text-danger';
        esito.textContent = 'Scegli una copia dall\'elenco.';
        return;
    }
    const r = await api('/api/admin/prestiti', 'POST', datiForm(formPrestito));
    esito.className = 'small mt-2 ' + (r.ok ? 'text-success' : 'text-danger');
    esito.textContent = r.ok ? 'Prestito registrato.' : r.dati.errore;
    if (r.ok) {
        document.getElementById('cerca-copia').value = '';
        formPrestito.elements.copia_id.value = '';
        caricaInCorso();
    }
});

async function caricaRichieste() {
    const r = await api('/api/admin/prestiti/richieste');
    const righe = r.dati.dati ?? [];
    const box = document.getElementById('richieste');
    if (righe.length === 0) { box.innerHTML = '<p class="text-body-secondary">Nessuna richiesta in attesa.</p>'; return; }
    box.innerHTML = `<ul class="list-group">${righe.map((x) => `
        <li class="list-group-item" data-id="${x.id}" data-libro="${x.libro_id}">
            <div class="d-flex justify-content-between"><strong>${esc(x.titolo)}</strong>
                <span class="small text-body-secondary">${data(x.creata_il.slice(0, 10))}</span></div>
            <div class="small mb-2">${esc(x.lettore)} · ${x.disponibili} copie disponibili</div>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" aria-label="Copia da consegnare"><option value="">Copia…</option></select>
                <button class="btn btn-sm btn-success" data-azione="accetta">Accetta</button>
                <button class="btn btn-sm btn-outline-danger" data-azione="rifiuta">Rifiuta</button>
            </div>
        </li>`).join('')}</ul>`;
    for (const li of box.querySelectorAll('li')) {
        const c = await api('/api/admin/prestiti/copie?libro=' + li.dataset.libro);
        li.querySelector('select').innerHTML += (c.dati.dati ?? [])
            .map((k) => `<option value="${k.id}">${esc(k.codice_inventario)} · ${esc(k.collocazione)}</option>`).join('');
    }
}

document.getElementById('richieste').addEventListener('click', async (ev) => {
    const azione = ev.target.dataset.azione;
    if (!azione) return;
    const li = ev.target.closest('li');
    let r;
    if (azione === 'accetta') {
        const copia = li.querySelector('select').value;
        if (!copia) { alert('Scegli la copia da consegnare.'); return; }
        r = await api(`/api/admin/prestiti/richieste/${li.dataset.id}/accetta`, 'POST', { copia_id: copia });
    } else {
        const motivo = prompt('Motivo del rifiuto (facoltativo):');
        if (motivo === null) return;
        r = await api(`/api/admin/prestiti/richieste/${li.dataset.id}/rifiuta`, 'POST', { motivo });
    }
    if (!r.ok) alert(r.dati.errore);
    caricaRichieste();
    caricaInCorso();
});

async function caricaInCorso() {
    const scaduti = document.getElementById('solo-scaduti').checked;
    const r = await api('/api/admin/prestiti' + (scaduti ? '?scaduti=1' : ''));
    const righe = r.dati.dati ?? [];
    const stati = document.getElementById('stati-conservazione').innerHTML;
    document.getElementById('in-corso').innerHTML = righe.length === 0
        ? '<p class="text-body-secondary">Nessun prestito.</p>'
        : `<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr>
            <th scope="col">Libro</th><th scope="col">Lettore</th><th scope="col">Scadenza</th><th scope="col"></th></tr></thead><tbody>
            ${righe.map((p) => `<tr class="${Number(p.scaduto) ? 'table-danger' : ''}" data-id="${p.id}">
                <td>${esc(p.titolo)}<br><span class="small text-body-secondary">${esc(p.codice_inventario)}</span></td>
                <td>${esc(p.lettore)}${Number(p.scaduto) ? `<br><a class="small" href="mailto:${esc(p.email)}">${esc(p.email)}</a>` : ''}</td>
                <td>${data(p.scadenza)}</td>
                <td class="text-end"><div class="d-flex gap-1 justify-content-end">
                    <select class="form-select form-select-sm w-auto" aria-label="Stato alla restituzione"><option value="">Stato invariato</option>${stati}</select>
                    <button class="btn btn-sm btn-outline-primary" data-restituisci>Restituito</button></div></td>
            </tr>`).join('')}</tbody></table></div>`;
}

document.getElementById('in-corso').addEventListener('click', async (ev) => {
    if (!ev.target.matches('[data-restituisci]')) return;
    const tr = ev.target.closest('tr');
    const r = await api(`/api/admin/prestiti/${tr.dataset.id}/restituzione`, 'POST',
        { stato_conservazione_id: tr.querySelector('select').value || null });
    if (!r.ok) alert(r.dati.errore);
    caricaInCorso();
});

document.getElementById('solo-scaduti').addEventListener('change', caricaInCorso);
caricaLettori();
caricaRichieste();
caricaInCorso();
