<?php use MyBiblio\Http\Csrf; use MyBiblio\Http\Sessione; $utente = Sessione::utente(); ?>
<nav class="navbar navbar-expand-md bg-dark" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">📚 <?= e(\MyBiblio\Core\Config::get('APP_NAME', 'My Biblio')) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Apri il menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/libri">Catalogo</a></li>
                <?php if ($utente !== null): ?>
                    <li class="nav-item"><a class="nav-link" href="/prestiti">I miei prestiti</a></li>
                <?php endif; ?>
                <?php if (($utente['ruolo'] ?? null) === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/admin/prestiti">Prestiti</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin">Amministrazione</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if ($utente === null): ?>
                    <li class="nav-item"><a class="nav-link" href="/login">Accedi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/registrazione">Registrati</a></li>
                <?php else: ?>
                    <li class="nav-item"><span class="navbar-text me-3">Ciao, <?= e($utente['nome']) ?></span></li>
                    <li class="nav-item">
                        <form method="post" action="/logout" class="d-inline">
                            <?= Csrf::campo() ?>
                            <button class="btn btn-outline-light btn-sm mt-1" type="submit">Esci</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
