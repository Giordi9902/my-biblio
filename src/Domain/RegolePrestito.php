<?php

declare(strict_types=1);

namespace MyBiblio\Domain;

use DateTimeImmutable;

/**
 * Le regole dei prestiti (RD-03, RD-04). Logica pura: i numeri arrivano dal costruttore.
 */
final class RegolePrestito
{
    public function __construct(
        public readonly int $durataGiorni = 30,
        public readonly int $massimoInCorso = 3,
    ) {
    }

    /** null se il lettore può ricevere un nuovo prestito, altrimenti il motivo (RD-04). */
    public function motivoRifiuto(int $inCorso, int $scaduti): ?string
    {
        if ($scaduti > 0) {
            return 'Ci sono prestiti scaduti da restituire prima di riceverne altri.';
        }
        if ($inCorso >= $this->massimoInCorso) {
            return "È stato raggiunto il massimo di {$this->massimoInCorso} prestiti in corso.";
        }
        return null;
    }

    public function scadenzaPredefinita(DateTimeImmutable $oggi): DateTimeImmutable
    {
        return $oggi->modify("+{$this->durataGiorni} days");
    }

    /** RD-03: un prestito in corso è scaduto se oggi è dopo la scadenza. */
    public function scaduto(DateTimeImmutable $scadenza, DateTimeImmutable $oggi): bool
    {
        return $oggi->format('Y-m-d') > $scadenza->format('Y-m-d');
    }
}
