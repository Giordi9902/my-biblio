<?php
/** Azioni sotto la scheda del libro: per ora, l'aggiunta di una copia (UC-08). */
use MyBiblio\Http\Sessione;
if (Sessione::ruolo() !== 'admin') {
    return;
}
?>
<details class="mt-3">
    <summary class="btn btn-outline-secondary btn-sm">+ Aggiungi una copia</summary>
    <form class="row g-2 mt-2" id="form-copia" data-libro="<?= (int) $libro['id'] ?>">
        <div class="col-md-3"><label class="form-label" for="c-inv">Inventario</label>
            <input class="form-control" id="c-inv" name="codice_inventario" value="<?= e($inventario ?? '') ?>" required></div>
        <div class="col-md-5"><label class="form-label" for="c-col">Collocazione</label>
            <select class="form-select" id="c-col" name="collocazione_id" required>
                <?php foreach ($collocazioni ?? [] as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"><?= e($c['biblioteca'] . ' · ' . $c['nome']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-2"><label class="form-label" for="c-stato">Stato</label>
            <select class="form-select" id="c-stato" name="stato_conservazione_id">
                <?php foreach ($stati ?? [] as $s): ?>
                    <option value="<?= (int) $s['id'] ?>"><?= e($s['nome']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Aggiungi</button></div>
        <div class="col-12 text-danger small" id="copia-errore" role="alert"></div>
    </form>
</details>
