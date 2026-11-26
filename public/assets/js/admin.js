// Dashboard di amministrazione: una tabella DataTables per scheda e un modale per creare e modificare.
'use strict';

const TIPI = {
    autori: { api: '/api/admin/autori', titolo: 'autore',
        colonne: [['cognome', 'Cognome'], ['nome', 'Nome']],
        campi: [['nome', 'Nome', 'text', true], ['cognome', 'Cognome', 'text', true], ['note', 'Note', 'textarea']] },
    editori: { api: '/api/admin/editori', titolo: 'editore',
        colonne: [['nome', 'Nome']], campi: [['nome', 'Nome', 'text', true]] },
    categorie: { api: '/api/admin/categorie', titolo: 'categoria',
        colonne: [['nome', 'Nome'], ['codice_dewey', 'Dewey']],
        campi: [['nome', 'Nome', 'text', true], ['codice_dewey', 'Codice Dewey', 'text']] },
    lingue: { api: '/api/admin/lingue', titolo: 'lingua',
        colonne: [['nome', 'Nome'], ['codice_iso', 'ISO']],
        campi: [['nome', 'Nome', 'text', true], ['codice_iso', 'Codice ISO (2 lettere)', 'text', true]] },
    biblioteche: { api: '/api/admin/biblioteche', titolo: 'biblioteca',
        colonne: [['nome', 'Nome'], ['indirizzo', 'Indirizzo']],
        campi: [['nome', 'Nome', 'text', true], ['indirizzo', 'Indirizzo', 'text']] },
    collocazioni: { api: '/api/admin/collocazioni', titolo: 'collocazione',
        colonne: [['biblioteca', 'Biblioteca'], ['nome', 'Nome']],
        campi: [['biblioteca_id', 'Biblioteca', 'biblioteche', true], ['nome', 'Nome', 'text', true]] },
};

let tipo = 'autori';
let tabella = null;
let righe = [];
const modale = new bootstrap.Modal('#modale');

async function carica() {
    const conf = TIPI[tipo];
    const r = await api(conf.api);
    righe = r.ok ? r.dati.dati : [];
    if (tabella) tabella.destroy();
    document.getElementById('tabella').innerHTML = '';
    tabella = new DataTable('#tabella', {
        data: righe,
        language: { url: '/assets/vendor/datatables/it-IT.json' },
        columns: [
            ...conf.colonne.map(([dato, titolo]) => ({ data: dato, title: titolo, render: (v) => esc(v) })),
            { data: 'id', title: '', orderable: false, className: 'text-end text-nowrap',
                render: (id) => `<button class="btn btn-sm btn-outline-primary" data-modifica="${id}">Modifica</button>
                                 <button class="btn btn-sm btn-outline-danger" data-elimina="${id}">Elimina</button>` },
        ],
    });
}

async function opzioni(tipoLista, scelto) {
    const r = await api(TIPI[tipoLista].api);
    return (r.dati.dati ?? []).map((x) => `<option value="${x.id}" ${String(x.id) === String(scelto) ? 'selected' : ''}>${esc(x.nome)}</option>`).join('');
}

async function apri(riga = null) {
    const conf = TIPI[tipo];
    document.getElementById('modale-titolo').textContent = (riga ? 'Modifica ' : 'Nuovo: ') + conf.titolo;
    document.getElementById('modale-errore').classList.add('d-none');
    const form = document.getElementById('modale-form');
    form.dataset.id = riga?.id ?? '';
    let html = '';
    for (const [nome, etichetta, tipoCampo, obbligatorio] of conf.campi) {
        const valore = riga?.[nome] ?? '';
        const req = obbligatorio ? 'required' : '';
        html += `<div class="mb-3"><label class="form-label" for="f-${nome}">${esc(etichetta)}${obbligatorio ? ' *' : ''}</label>`;
        if (tipoCampo === 'textarea') {
            html += `<textarea class="form-control" id="f-${nome}" name="${nome}" rows="3">${esc(valore)}</textarea>`;
        } else if (TIPI[tipoCampo]) {
            html += `<select class="form-select" id="f-${nome}" name="${nome}" ${req}>${await opzioni(tipoCampo, valore)}</select>`;
        } else {
            html += `<input class="form-control" id="f-${nome}" name="${nome}" value="${esc(valore)}" ${req}>`;
        }
        html += '</div>';
    }
    document.getElementById('modale-campi').innerHTML = html;
    modale.show();
}

document.getElementById('modale-form').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const form = ev.currentTarget;
    const id = form.dataset.id;
    const r = await api(id ? `${TIPI[tipo].api}/${id}` : TIPI[tipo].api, 'POST', datiForm(form));
    if (!r.ok) {
        const box = document.getElementById('modale-errore');
        box.textContent = r.dati.errore;
        box.classList.remove('d-none');
        return;
    }
    modale.hide();
    carica();
});

document.getElementById('tabella').addEventListener('click', async (ev) => {
    const mod = ev.target.dataset.modifica;
    const eli = ev.target.dataset.elimina;
    if (mod) apri(righe.find((x) => String(x.id) === mod));
    if (eli && confirm('Eliminare questo elemento?')) {
        const r = await api(`${TIPI[tipo].api}/${eli}`, 'DELETE');
        r.ok ? carica() : alert(r.dati.errore); // RD-08: un valore in uso non si elimina
    }
});

document.getElementById('nuovo').addEventListener('click', () => apri());
document.querySelectorAll('#schede [data-tipo]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('#schede .nav-link').forEach((x) => x.classList.toggle('active', x === b));
    tipo = b.dataset.tipo;
    carica();
}));

carica();
