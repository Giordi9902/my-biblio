<?php use MyBiblio\Http\Sessione; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Catalogo</h1>
    <?php if (Sessione::ruolo() === 'admin'): ?>
        <a class="btn btn-primary" href="/libri/nuovo">+ Nuovo libro</a>
    <?php endif; ?>
</div>
<form class="row g-2 mb-3" method="get" action="/libri" role="search">
    <div class="col-md-7">
        <label class="visually-hidden" for="q">Cerca</label>
        <input class="form-control" id="q" name="q" type="search" value="<?= e($q) ?>"
               placeholder="Titolo, autore o ISBN">
    </div>
    <div class="col-md-3">
        <label class="visually-hidden" for="categoria">Categoria</label>
        <select class="form-select" id="categoria" name="categoria">
            <option value="">Tutte le categorie</option>
            <?php foreach ($categorie as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $categoria === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary" type="submit">Cerca</button></div>
</form>

<?php if ($libri === []): ?>
    <div class="alert alert-info">
        Nessun libro corrisponde alla ricerca. <a href="/libri">Cancella i filtri</a>.
    </div>
<?php else: ?>
    <p class="text-body-secondary small"><?= count($libri) ?> libri</p>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th scope="col">Titolo</th><th scope="col">Autori</th><th scope="col">Categoria</th>
                <th scope="col" class="text-end">Disponibili</th></tr></thead>
            <tbody>
            <?php foreach ($libri as $l): ?>
                <tr>
                    <td><a href="/libri/<?= (int) $l['id'] ?>"><?= e($l['titolo']) ?></a>
                        <?php if ($l['anno']): ?><span class="text-body-secondary small">(<?= (int) $l['anno'] ?>)</span><?php endif; ?></td>
                    <td><?= e($l['autori']) ?></td>
                    <td><?= e($l['categoria']) ?></td>
                    <td class="text-end">
                        <span class="badge <?= $l['disponibili'] > 0 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                            <?= (int) $l['disponibili'] ?> / <?= (int) $l['copie'] ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
