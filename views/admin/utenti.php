<h1 class="h3 mb-3">Utenti</h1>
<form class="row g-2 mb-4" id="nuovo-utente" novalidate>
    <div class="col-md-3"><label class="form-label" for="u-nome">Nome</label><input class="form-control" id="u-nome" name="nome" required></div>
    <div class="col-md-3"><label class="form-label" for="u-cognome">Cognome</label><input class="form-control" id="u-cognome" name="cognome" required></div>
    <div class="col-md-3"><label class="form-label" for="u-email">Email</label><input class="form-control" id="u-email" name="email" type="email" required></div>
    <div class="col-md-2"><label class="form-label" for="u-ruolo">Ruolo</label>
        <select class="form-select" id="u-ruolo" name="ruolo"><option value="base">Lettore</option><option value="admin">Amministratore</option></select></div>
    <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Crea</button></div>
    <div class="col-12 small" id="u-esito" role="status"></div>
</form>
<div class="table-responsive">
    <table class="table align-middle" id="utenti">
        <thead><tr><th scope="col">Tessera</th><th scope="col">Nome</th><th scope="col">Email</th>
            <th scope="col">Ruolo</th><th scope="col">Attivo</th><th scope="col"></th></tr></thead>
        <tbody></tbody>
    </table>
</div>
