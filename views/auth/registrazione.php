<?php use MyBiblio\Core\View; use MyBiblio\Http\Csrf; use MyBiblio\Controller\AuthController; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <h1 class="h3 mb-3">Registrati</h1>
        <p class="text-body-secondary">Ti chiediamo solo i dati necessari per i prestiti.</p>
        <form method="post" action="/registrazione" novalidate>
            <?= Csrf::campo() ?>
            <?= View::render('auth/_campo', ['nome' => 'nome', 'etichetta' => 'Nome', 'valore' => $dati['nome'] ?? '', 'errori' => $errori, 'autocomplete' => 'given-name'], null) ?>
            <?= View::render('auth/_campo', ['nome' => 'cognome', 'etichetta' => 'Cognome', 'valore' => $dati['cognome'] ?? '', 'errori' => $errori, 'autocomplete' => 'family-name'], null) ?>
            <?= View::render('auth/_campo', ['nome' => 'email', 'etichetta' => 'Email', 'tipo' => 'email', 'valore' => $dati['email'] ?? '', 'errori' => $errori, 'autocomplete' => 'email'], null) ?>
            <?= View::render('auth/_campo', ['nome' => 'password', 'etichetta' => 'Password (almeno ' . AuthController::PASSWORD_MIN . ' caratteri)', 'tipo' => 'password', 'errori' => $errori, 'autocomplete' => 'new-password'], null) ?>
            <?= View::render('auth/_campo', ['nome' => 'conferma', 'etichetta' => 'Ripeti la password', 'tipo' => 'password', 'errori' => $errori, 'autocomplete' => 'new-password'], null) ?>
            <button class="btn btn-primary w-100" type="submit">Crea l'account</button>
        </form>
    </div>
</div>
