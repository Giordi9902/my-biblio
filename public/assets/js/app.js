// Funzioni comuni: chiamate all'API con il token CSRF e messaggi di errore.
'use strict';

const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/** Chiama l'API: restituisce {ok, stato, dati}. Non lancia eccezioni per gli errori HTTP. */
async function api(url, metodo = 'GET', corpo = null) {
    const opzioni = { method: metodo, headers: { 'X-CSRF-Token': csrf, 'Accept': 'application/json' } };
    if (corpo !== null) {
        opzioni.headers['Content-Type'] = 'application/json';
        opzioni.body = JSON.stringify(corpo);
    }
    const risposta = await fetch(url, opzioni);
    const dati = await risposta.json().catch(() => ({ errore: 'Risposta non valida dal server.' }));
    return { ok: risposta.ok, stato: risposta.status, dati };
}

/** Escape per inserire testo in HTML costruito a mano. */
function esc(testo) {
    const d = document.createElement('div');
    d.textContent = testo ?? '';
    return d.innerHTML;
}

/** I campi di un form come oggetto (i select vuoti diventano null). */
function datiForm(form) {
    const dati = {};
    new FormData(form).forEach((v, k) => { dati[k] = v === '' ? null : v; });
    return dati;
}
