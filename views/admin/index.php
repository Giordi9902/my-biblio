<?php /** Dashboard: una scheda per anagrafica, tabelle DataTables e un modale comune. */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Amministrazione</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/admin/prestiti">Prestiti</a>
        <a class="btn btn-outline-secondary" href="/admin/utenti">Gestisci gli utenti</a>
    </div>
</div>
<ul class="nav nav-tabs flex-nowrap overflow-auto" id="schede" role="tablist">
    <?php foreach (['autori' => 'Autori', 'editori' => 'Editori', 'categorie' => 'Categorie', 'lingue' => 'Lingue',
                    'biblioteche' => 'Biblioteche', 'collocazioni' => 'Collocazioni'] as $tipo => $nome): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link<?= $tipo === 'autori' ? ' active' : '' ?>" type="button" role="tab"
                    data-tipo="<?= $tipo ?>"><?= $nome ?></button>
        </li>
    <?php endforeach; ?>
</ul>
<div class="border border-top-0 rounded-bottom p-3">
    <div class="d-flex justify-content-end mb-2">
        <button class="btn btn-primary btn-sm" type="button" id="nuovo">+ Nuovo</button>
    </div>
    <table class="table table-striped w-100" id="tabella"></table>
</div>

<div class="modal fade" id="modale" tabindex="-1" aria-labelledby="modale-titolo" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="modale-form" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="modale-titolo">Nuovo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="modale-errore" role="alert"></div>
                <div id="modale-campi"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annulla</button>
                <button type="submit" class="btn btn-primary">Salva</button>
            </div>
        </form>
    </div>
</div>
