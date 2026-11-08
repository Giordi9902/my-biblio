<?php

declare(strict_types=1);

/**
 * Escape per l'HTML: ogni valore stampato in una vista passa da qui.
 */
function e(mixed $valore): string
{
    return htmlspecialchars((string) ($valore ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
