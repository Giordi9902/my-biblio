// Form del libro come procedura guidata in quattro passi (UC-07).
'use strict';

const form = document.getElementById('form-libro');
const passi = [...form.querySelectorAll('.passo')].map((f) => f.dataset.passo);
let corrente = 0;

function mostra(indice) {
    corrente = Math.max(0, Math.min(indice, passi.length - 1));
    form.querySelectorAll('.passo').forEach((f) => f.classList.toggle('d-none', f.dataset.passo !== passi[corrente]));
    document.querySelectorAll('#passi .nav-link').forEach((l) => l.classList.toggle('active', l.dataset.passo === passi[corrente]));
    document.getElementById('indietro').classList.toggle('invisible', corrente === 0);
    document.getElementById('avanti').classList.toggle('d-none', corrente === passi.length - 1);
    document.getElementById('salva').classList.toggle('d-none', corrente !== passi.length - 1);
    if (passi[corrente] === '4') riepilogo();
}

function testoScelto(nome) {
    const el = form.elements[nome];
    if (!el) return '';
    return el.tagName === 'SELECT' ? (el.value ? el.selectedOptions[0].textContent : '') : el.value;
}

function contributi() {
    return [...form.querySelectorAll('.contributo')]
        .map((r) => ({ autore_id: r.querySelector('[name=autore_id]').value, ruolo_id: r.querySelector('[name=ruolo_id]').value }))
        .filter((c) => c.autore_id !== '');
}

function riepilogo() {
    const righe = [['Titolo', 'titolo'], ['ISBN', 'isbn'], ['Editore', 'editore_id'], ['Anno', 'anno'],
        ['Categoria', 'categoria_id'], ['Lingua', 'lingua_id'], ['Inventario', 'codice_inventario'],
        ['Collocazione', 'collocazione_id']];
    const autori = [...form.querySelectorAll('.contributo')]
        .filter((r) => r.querySelector('[name=autore_id]').value)
        .map((r) => `${r.querySelector('[name=autore_id]').selectedOptions[0].textContent} (${r.querySelector('[name=ruolo_id]').selectedOptions[0].textContent})`);
    let html = '';
    for (const [etichetta, nome] of righe) {
        if (form.elements[nome]) html += `<dt class="col-sm-3">${etichetta}</dt><dd class="col-sm-9">${esc(testoScelto(nome)) || '—'}</dd>`;
    }
    html += `<dt class="col-sm-3">Autori</dt><dd class="col-sm-9">${esc(autori.join('; ')) || '—'}</dd>`;
    document.getElementById('riepilogo').innerHTML = html;
}

function mostraErrori(r) {
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback.dinamico').forEach((el) => el.remove());
    const campi = r.dati.campi ?? {};
    let primoPasso = null;
    for (const [chiave, messaggio] of Object.entries(campi)) {
        const nome = chiave.replace('copia.', '');
        const el = form.elements[nome];
        const box = el ? null : form.querySelector(`[data-errore="${nome}"]`);
        if (el && el.classList) {
            el.classList.add('is-invalid');
            el.insertAdjacentHTML('afterend', `<div class="invalid-feedback dinamico">${esc(messaggio)}</div>`);
        } else if (box) {
            box.textContent = messaggio;
        }
        const passo = (el?.closest?.('.passo') ?? box?.closest('.passo'))?.dataset.passo;
        if (passo && primoPasso === null) primoPasso = passi.indexOf(passo);
    }
    const errore = document.getElementById('errore');
    errore.innerHTML = esc(r.dati.errore);
    if (r.dati.libro_id) {
        errore.innerHTML += ` <a href="/libri/${r.dati.libro_id}">Apri il libro esistente e aggiungi una copia</a>.`;
    }
    errore.classList.remove('d-none');
    if (primoPasso !== null) mostra(primoPasso);
}

form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const d = datiForm(form);
    const corpo = {
        titolo: d.titolo, isbn: d.isbn, sottotitolo: d.sottotitolo, editore_id: d.editore_id, anno: d.anno,
        pagine: d.pagine, categoria_id: d.categoria_id, lingua_id: d.lingua_id, descrizione: d.descrizione,
        contributi: contributi(),
        copia: { codice_inventario: d.codice_inventario, collocazione_id: d.collocazione_id, stato_conservazione_id: d.stato_conservazione_id },
    };
    const id = form.dataset.id;
    const salva = document.getElementById('salva');
    salva.disabled = true; // niente doppio invio
    const r = await api(id ? `/api/libri/${id}` : '/api/libri', 'POST', corpo);
    salva.disabled = false;
    if (r.ok) {
        location.href = `/libri/${r.dati.id}`;
    } else {
        mostraErrori(r); // UC-07 6a: i dati inseriti restano nel form
    }
});

document.getElementById('avanti').addEventListener('click', () => mostra(corrente + 1));
document.getElementById('indietro').addEventListener('click', () => mostra(corrente - 1));

document.getElementById('aggiungi-autore').addEventListener('click', () => {
    const righe = form.querySelectorAll('.contributo');
    const nuova = righe[righe.length - 1].cloneNode(true);
    nuova.querySelector('[name=autore_id]').value = '';
    document.getElementById('contributi').append(nuova);
});

form.addEventListener('click', (ev) => {
    if (ev.target.matches('[data-rimuovi]') && form.querySelectorAll('.contributo').length > 1) {
        ev.target.closest('.contributo').remove();
    }
});

// UC-07 flussi 2b e 3a: editore o autore creati senza lasciare il form.
form.querySelectorAll('[data-nuovo]').forEach((b) => b.addEventListener('click', async () => {
    const tipo = b.dataset.nuovo;
    const corpo = tipo === 'editore'
        ? { nome: prompt('Nome del nuovo editore:') }
        : { nome: prompt('Nome del nuovo autore:'), cognome: prompt('Cognome del nuovo autore:') };
    if (!corpo.nome) return;
    const r = await api(tipo === 'editore' ? '/api/admin/editori' : '/api/admin/autori', 'POST', corpo);
    if (!r.ok) { alert(r.dati.errore); return; }
    const selettori = tipo === 'editore' ? [form.elements.editore_id] : [...form.querySelectorAll('[name=autore_id]')];
    const etichetta = tipo === 'editore' ? corpo.nome : `${corpo.cognome}, ${corpo.nome}`;
    selettori.forEach((s) => s.add(new Option(etichetta, r.dati.id)));
    if (tipo === 'editore') {
        form.elements.editore_id.value = r.dati.id;
    } else {
        const vuoto = [...form.querySelectorAll('[name=autore_id]')].find((s) => s.value === '') ?? selettori[selettori.length - 1];
        vuoto.value = r.dati.id;
    }
}));

document.getElementById('elimina')?.addEventListener('click', async () => {
    if (!confirm('Eliminare il libro e tutte le sue copie?')) return;
    const r = await api(`/api/libri/${form.dataset.id}`, 'DELETE');
    if (r.ok) location.href = '/libri'; else alert(r.dati.errore);
});

mostra(0);
