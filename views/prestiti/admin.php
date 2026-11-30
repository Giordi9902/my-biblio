<h1 class="h3 mb-3">Prestiti</h1>
<div class="row g-4">
    <div class="col-lg-5">
        <h2 class="h5">Nuovo prestito</h2>
        <form class="card card-body" id="form-prestito" novalidate>
            <div class="mb-2">
                <label class="form-label" for="cerca-copia">Copia (inventario o titolo)</label>
                <input class="form-control" id="cerca-copia" list="copie-trovate" autocomplete="off" placeholder="INV-0012">
                <datalist id="copie-trovate"></datalist>
                <input type="hidden" name="copia_id">
            </div>
            <div class="mb-2">
                <label class="form-label" for="utente_id">Lettore</label>
                <select class="form-select" id="utente_id" name="utente_id" required></select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="scadenza">Scadenza</label>
                <input class="form-control" id="scadenza" name="scadenza" type="date"
                       value="<?= e(date('Y-m-d', (int) strtotime("+$giorni days"))) ?>">
            </div>
            <button class="btn btn-primary" type="submit">Registra il prestito</button>
            <div class="small mt-2" id="esito-prestito" role="status"></div>
        </form>
    </div>
    <div class="col-lg-7">
        <h2 class="h5">Richieste in attesa</h2>
        <div id="richieste" class="mb-4"></div>
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">In corso</h2>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="solo-scaduti">
                <label class="form-check-label" for="solo-scaduti">Solo scaduti</label>
            </div>
        </div>
        <div id="in-corso" class="mt-2"></div>
    </div>
</div>
<template id="stati-conservazione">
    <?php foreach ($stati as $s): ?><option value="<?= (int) $s['id'] ?>"><?= e($s['nome']) ?></option><?php endforeach; ?>
</template>
