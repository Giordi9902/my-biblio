<?php /** Campo di un form con etichetta ed errore. @var string $nome @var string $etichetta */ ?>
<div class="mb-3">
    <label class="form-label" for="<?= e($nome) ?>"><?= e($etichetta) ?></label>
    <input class="form-control<?= isset($errori[$nome]) ? ' is-invalid' : '' ?>" id="<?= e($nome) ?>"
           name="<?= e($nome) ?>" type="<?= e($tipo ?? 'text') ?>" value="<?= e($valore ?? '') ?>"
           <?= isset($errori[$nome]) ? 'aria-describedby="' . e($nome) . '-errore"' : '' ?>
           autocomplete="<?= e($autocomplete ?? 'off') ?>" required>
    <?php if (isset($errori[$nome])): ?>
        <div class="invalid-feedback" id="<?= e($nome) ?>-errore"><?= e($errori[$nome]) ?></div>
    <?php endif; ?>
</div>
