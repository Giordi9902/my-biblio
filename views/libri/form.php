<?php
/** Form del libro in quattro passi (UC-07). Il JS lo trasforma in una procedura guidata. */
$modifica = $libro !== null;
$contributi = $libro['contributi'] ?? [['autore_id' => null, 'ruolo_id' => 1]];
$opzioni = function (array $righe, ?int $scelto, callable $etichetta): string {
    $html = '';
    foreach ($righe as $r) {
        $html .= '<option value="' . (int) $r['id'] . '"' . ((int) $r['id'] === $scelto ? ' selected' : '') . '>'
            . e($etichetta($r)) . '</option>';
    }
    return $html;
};
$nome = fn ($r) => $r['nome'];
$autore = fn ($r) => $r['cognome'] . ', ' . $r['nome'];
?>
<h1 class="h3 mb-3"><?= e($titolo) ?></h1>
<ol class="nav nav-pills mb-3 small" id="passi" aria-label="Passi">
    <li class="nav-item"><span class="nav-link active" data-passo="1">1. Dati del libro</span></li>
    <li class="nav-item"><span class="nav-link" data-passo="2">2. Autori</span></li>
    <?php if (!$modifica): ?><li class="nav-item"><span class="nav-link" data-passo="3">3. Prima copia</span></li><?php endif; ?>
    <li class="nav-item"><span class="nav-link" data-passo="4">4. Riepilogo</span></li>
</ol>
<div class="alert alert-danger d-none" id="errore" role="alert"></div>

<form id="form-libro" data-id="<?= $modifica ? (int) $libro['id'] : '' ?>" novalidate>
    <fieldset class="passo" data-passo="1">
        <legend class="h5">Dati del libro</legend>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="titolo">Titolo *</label>
                <input class="form-control" id="titolo" name="titolo" value="<?= e($libro['titolo'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label" for="isbn">ISBN</label>
                <input class="form-control" id="isbn" name="isbn" value="<?= e($libro['isbn'] ?? '') ?>" inputmode="numeric"
                       placeholder="978-88-…"></div>
            <div class="col-12"><label class="form-label" for="sottotitolo">Sottotitolo</label>
                <input class="form-control" id="sottotitolo" name="sottotitolo" value="<?= e($libro['sottotitolo'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="editore_id">Editore</label>
                <div class="input-group">
                    <select class="form-select" id="editore_id" name="editore_id"><option value="">—</option>
                        <?= $opzioni($liste['editori'], $libro['editore_id'] ?? null, $nome) ?></select>
                    <button class="btn btn-outline-secondary" type="button" data-nuovo="editore">Nuovo</button>
                </div></div>
            <div class="col-md-3"><label class="form-label" for="anno">Anno</label>
                <input class="form-control" id="anno" name="anno" type="number" value="<?= e($libro['anno'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="pagine">Pagine</label>
                <input class="form-control" id="pagine" name="pagine" type="number" value="<?= e($libro['pagine'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="categoria_id">Categoria</label>
                <select class="form-select" id="categoria_id" name="categoria_id"><option value="">—</option>
                    <?= $opzioni($liste['categorie'], $libro['categoria_id'] ?? null, $nome) ?></select></div>
            <div class="col-md-6"><label class="form-label" for="lingua_id">Lingua</label>
                <select class="form-select" id="lingua_id" name="lingua_id"><option value="">—</option>
                    <?= $opzioni($liste['lingue'], $libro['lingua_id'] ?? 1, $nome) ?></select></div>
            <div class="col-12"><label class="form-label" for="descrizione">Descrizione</label>
                <textarea class="form-control" id="descrizione" name="descrizione" rows="3"><?= e($libro['descrizione'] ?? '') ?></textarea></div>
        </div>
    </fieldset>

    <fieldset class="passo" data-passo="2">
        <legend class="h5">Autori</legend>
        <div id="contributi">
            <?php foreach ($contributi as $c): ?>
                <div class="row g-2 mb-2 contributo">
                    <div class="col-md-6"><label class="visually-hidden">Autore</label>
                        <select class="form-select" name="autore_id"><option value="">Scegli l'autore…</option>
                            <?= $opzioni($liste['autori'], $c['autore_id'] ?? null, $autore) ?></select></div>
                    <div class="col-md-4"><label class="visually-hidden">Ruolo</label>
                        <select class="form-select" name="ruolo_id"><?= $opzioni($liste['ruoli_contributo'], (int) ($c['ruolo_id'] ?? 1), $nome) ?></select></div>
                    <div class="col-md-2"><button class="btn btn-outline-danger w-100" type="button" data-rimuovi>Togli</button></div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-outline-secondary btn-sm" type="button" id="aggiungi-autore">+ Un altro autore</button>
        <button class="btn btn-outline-secondary btn-sm" type="button" data-nuovo="autore">Nuovo autore</button>
        <div class="text-danger small mt-2" data-errore="contributi"></div>
    </fieldset>

    <?php if (!$modifica): ?>
    <fieldset class="passo" data-passo="3">
        <legend class="h5">Prima copia</legend>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="codice_inventario">Codice di inventario *</label>
                <input class="form-control" id="codice_inventario" name="codice_inventario" value="<?= e($inventario) ?>" required></div>
            <div class="col-md-5"><label class="form-label" for="collocazione_id">Collocazione *</label>
                <select class="form-select" id="collocazione_id" name="collocazione_id" required><option value="">—</option>
                    <?= $opzioni($liste['collocazioni'], null, fn ($r) => $r['biblioteca'] . ' · ' . $r['nome']) ?></select></div>
            <div class="col-md-3"><label class="form-label" for="stato_conservazione_id">Stato *</label>
                <select class="form-select" id="stato_conservazione_id" name="stato_conservazione_id">
                    <?= $opzioni($liste['stati_conservazione'], 2, $nome) ?></select></div>
        </div>
    </fieldset>
    <?php endif; ?>

    <fieldset class="passo" data-passo="4">
        <legend class="h5">Riepilogo</legend>
        <dl class="row" id="riepilogo"></dl>
    </fieldset>

    <div class="d-flex justify-content-between mt-3">
        <button class="btn btn-outline-secondary" type="button" id="indietro">Indietro</button>
        <div>
            <?php if ($modifica): ?>
                <button class="btn btn-outline-danger me-2" type="button" id="elimina">Elimina il libro</button>
            <?php endif; ?>
            <button class="btn btn-primary" type="button" id="avanti">Avanti</button>
            <button class="btn btn-success" type="submit" id="salva">Salva</button>
        </div>
    </div>
</form>
