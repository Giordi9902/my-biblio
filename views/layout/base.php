<?php /** @var string $contenuto @var string $titolo */ ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titolo ?? '') ?> · <?= e(\MyBiblio\Core\Config::get('APP_NAME', 'My Biblio')) ?></title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
    <?php foreach ($stili ?? [] as $css): ?>
    <link rel="stylesheet" href="<?= e($css) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="/assets/css/app.css">
    <meta name="csrf-token" content="<?= e(\MyBiblio\Http\Csrf::token()) ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<a class="visually-hidden-focusable" href="#contenuto">Vai al contenuto</a>
<?= \MyBiblio\Core\View::render('layout/menu', get_defined_vars(), null) ?>
<main id="contenuto" class="container my-4 flex-grow-1">
    <?= \MyBiblio\Core\View::render('layout/flash', [], null) ?>
    <?= $contenuto ?>
</main>
<footer class="border-top py-3 text-center text-body-secondary small">
    <?= e(\MyBiblio\Core\Config::get('APP_NAME', 'My Biblio')) ?> · gestionale per piccole biblioteche
</footer>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/assets/js/app.js"></script>
<?php foreach ($script ?? [] as $s): ?>
<script src="<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
