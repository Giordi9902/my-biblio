<?php
use MyBiblio\Core\View;
use MyBiblio\Http\Sessione;
$admin = Sessione::ruolo() === 'admin';
$disponibili = count(array_filter($libro['copie'], fn ($c) => $c['disponibilita'] === 'disponibile'));
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/libri">Catalogo</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($libro['titolo']) ?></li></ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
    <div>
        <h1 class="h3 mb-1"><?= e($libro['titolo']) ?></h1>
        <?php if ($libro['sottotitolo']): ?><p class="lead mb-1"><?= e($libro['sottotitolo']) ?></p><?php endif; ?>
        <p class="mb-3">
            <?php foreach ($libro['contributi'] as $i => $c): ?>
                <?= $i > 0 ? ' · ' : '' ?><?= e($c['nome'] . ' ' . $c['cognome']) ?>
                <?php if ($c['ruolo'] !== 'Autore'): ?><span class="text-body-secondary">(<?= e(mb_strtolower($c['ruolo'])) ?>)</span><?php endif; ?>
            <?php endforeach; ?>
        </p>
    </div>
    <?php if ($admin): ?>
        <a class="btn btn-outline-primary" href="/libri/<?= (int) $libro['id'] ?>/modifica">Modifica</a>
    <?php endif; ?>
</div>

<dl class="row">
    <dt class="col-sm-3">Editore</dt><dd class="col-sm-9"><?= e($libro['editore'] ?? '—') ?></dd>
    <dt class="col-sm-3">Anno</dt><dd class="col-sm-9"><?= e($libro['anno'] ?? '—') ?></dd>
    <dt class="col-sm-3">Categoria</dt><dd class="col-sm-9"><?= e($libro['categoria'] ?? '—') ?></dd>
    <dt class="col-sm-3">Lingua</dt><dd class="col-sm-9"><?= e($libro['lingua'] ?? '—') ?></dd>
    <dt class="col-sm-3">Pagine</dt><dd class="col-sm-9"><?= e($libro['pagine'] ?? '—') ?></dd>
    <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9"><?= e($libro['isbn'] ?? '—') ?></dd>
</dl>
<?php if ($libro['descrizione']): ?><p><?= nl2br(e($libro['descrizione'])) ?></p><?php endif; ?>

<h2 class="h5 mt-4">Copie <span class="text-body-secondary small">(<?= $disponibili ?> disponibili su <?= count($libro['copie']) ?>)</span></h2>
<?php if ($libro['copie'] === []): ?>
    <p class="text-body-secondary">Nessuna copia registrata.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th scope="col">Inventario</th><th scope="col">Dove si trova</th><th scope="col">Stato</th><th scope="col">Disponibilità</th></tr></thead>
            <tbody>
            <?php foreach ($libro['copie'] as $c): ?>
                <tr>
                    <td><?= e($c['codice_inventario']) ?></td>
                    <td><?= e($c['biblioteca'] . ' · ' . $c['collocazione']) ?></td>
                    <td><?= e($c['stato']) ?></td>
                    <td><?= View::render('libri/_disponibilita', ['stato' => $c['disponibilita']], null) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= View::render('libri/_azioni', get_defined_vars(), null) ?>
