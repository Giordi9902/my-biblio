<?php use MyBiblio\Http\Csrf; ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-3">Password dimenticata</h1>
        <p>Scrivi l'email con cui ti sei registrato: ti manderemo un link per sceglierne una nuova.</p>
        <form method="post" action="/password/recupero">
            <?= Csrf::campo() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Mandami il link</button>
        </form>
    </div>
</div>
