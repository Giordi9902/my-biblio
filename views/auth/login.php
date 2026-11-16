<?php use MyBiblio\Http\Csrf; ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-3">Accedi</h1>
        <?php if (!empty($errore)): ?>
            <div class="alert alert-danger" role="alert"><?= e($errore) ?></div>
        <?php endif; ?>
        <form method="post" action="/login" novalidate>
            <?= Csrf::campo() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>"
                       autocomplete="username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password"
                       autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Accedi</button>
        </form>
        <p class="mt-3 small"><a href="/password/recupero">Password dimenticata?</a> ·
            <a href="/registrazione">Non hai un account? Registrati</a></p>
    </div>
</div>
