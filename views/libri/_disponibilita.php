<?php
/** Badge della disponibilità di una copia. @var string $stato */
[$classe, $testo] = match ($stato) {
    'disponibile' => ['text-bg-success', 'Disponibile'],
    'in_prestito' => ['text-bg-warning', 'In prestito'],
    'smarrita'    => ['text-bg-danger', 'Smarrita'],
    default       => ['text-bg-secondary', 'Ritirata'],
};
?>
<span class="badge <?= $classe ?>"><?= $testo ?></span>
