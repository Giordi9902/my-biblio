<?php use MyBiblio\Core\View; use MyBiblio\Http\Csrf; use MyBiblio\Controller\AuthController; ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-3">Scegli la password</h1>
        <form method="post" action="/password/<?= e($token) ?>" novalidate>
            <?= Csrf::campo() ?>
            <?= View::render('auth/_campo', ['nome' => 'password', 'etichetta' => 'Nuova password (almeno ' . AuthController::PASSWORD_MIN . ' caratteri)', 'tipo' => 'password', 'errori' => $errori, 'autocomplete' => 'new-password'], null) ?>
            <?= View::render('auth/_campo', ['nome' => 'conferma', 'etichetta' => 'Ripeti la password', 'tipo' => 'password', 'errori' => $errori, 'autocomplete' => 'new-password'], null) ?>
            <button class="btn btn-primary w-100" type="submit">Salva</button>
        </form>
    </div>
</div>
