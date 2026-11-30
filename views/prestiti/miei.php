<?php
$inCorso = array_filter($prestiti, fn ($p) => $p['restituito_il'] === null);
$restituiti = array_filter($prestiti, fn ($p) => $p['restituito_il'] !== null);
$data = fn (?string $d) => $d ? date('d/m/Y', (int) strtotime($d)) : '';
?>
<h1 class="h3 mb-3">I miei prestiti</h1>

<h2 class="h5">In corso</h2>
<?php if ($inCorso === []): ?>
    <p class="text-body-secondary">Nessun prestito in corso. <a href="/libri">Cerca un libro nel catalogo</a>.</p>
<?php else: ?>
    <ul class="list-group mb-4">
        <?php foreach ($inCorso as $p): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center<?= $p['scaduto'] ? ' list-group-item-danger' : '' ?>">
                <span><a href="/libri/<?= (int) $p['libro_id'] ?>"><?= e($p['titolo']) ?></a>
                    <span class="text-body-secondary small">· copia <?= e($p['codice_inventario']) ?></span></span>
                <span class="small"><?= $p['scaduto'] ? '<strong>Scaduto</strong> il ' : 'Scade il ' ?><?= $data($p['scadenza']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($richieste !== []): ?>
    <h2 class="h5">Richieste</h2>
    <ul class="list-group mb-4">
        <?php foreach ($richieste as $r): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="/libri/<?= (int) $r['libro_id'] ?>"><?= e($r['titolo']) ?></a>
                <?php if ($r['stato'] === 'in_attesa'): ?>
                    <span class="badge text-bg-info">In attesa dal <?= $data($r['creata_il']) ?></span>
                <?php else: ?>
                    <span class="small text-danger">Rifiutata<?= $r['motivo'] ? ': ' . e($r['motivo']) : '' ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2 class="h5">Restituiti</h2>
<?php if ($restituiti === []): ?>
    <p class="text-body-secondary">Ancora nessuno.</p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($restituiti as $p): ?>
            <li class="list-group-item d-flex justify-content-between">
                <a href="/libri/<?= (int) $p['libro_id'] ?>"><?= e($p['titolo']) ?></a>
                <span class="small text-body-secondary">dal <?= $data($p['data_inizio']) ?> al <?= $data($p['restituito_il']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
