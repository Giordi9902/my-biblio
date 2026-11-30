<?php

declare(strict_types=1);

namespace MyBiblio\Domain;

use RuntimeException;

/**
 * Una regola dei prestiti impedisce l'operazione. Il messaggio è pensato per l'utente.
 */
final class PrestitoNonPossibile extends RuntimeException
{
}
