<?php foreach (\MyBiblio\Http\Sessione::prendiFlash() as $f): ?>
    <div class="alert alert-<?= e($f['tipo']) ?> alert-dismissible fade show" role="status">
        <?= e($f['messaggio']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
    </div>
<?php endforeach; ?>
