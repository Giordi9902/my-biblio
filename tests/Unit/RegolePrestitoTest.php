<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Unit;

use DateTimeImmutable;
use MyBiblio\Domain\RegolePrestito;
use PHPUnit\Framework\TestCase;

final class RegolePrestitoTest extends TestCase
{
    private RegolePrestito $regole;

    protected function setUp(): void
    {
        $this->regole = new RegolePrestito(durataGiorni: 30, massimoInCorso: 3);
    }

    public function testUnLettoreSenzaPrestitiPuoRiceverne(): void
    {
        self::assertNull($this->regole->motivoRifiuto(inCorso: 0, scaduti: 0));
    }

    public function testSottoIlMassimoSiPuo(): void
    {
        self::assertNull($this->regole->motivoRifiuto(inCorso: 2, scaduti: 0));
    }

    public function testAlMassimoNonSiPuo(): void
    {
        self::assertStringContainsString('massimo di 3', (string) $this->regole->motivoRifiuto(inCorso: 3, scaduti: 0));
    }

    public function testUnPrestitoScadutoBloccaAncheSottoIlMassimo(): void
    {
        self::assertStringContainsString('scaduti', (string) $this->regole->motivoRifiuto(inCorso: 1, scaduti: 1));
    }

    public function testLaScadenzaPredefinitaETrentaGiorniDopo(): void
    {
        $scadenza = $this->regole->scadenzaPredefinita(new DateTimeImmutable('2026-12-20'));
        self::assertSame('2027-01-19', $scadenza->format('Y-m-d'));
    }

    public function testIlGiornoDellaScadenzaNonEScaduto(): void
    {
        $scadenza = new DateTimeImmutable('2026-12-05');
        self::assertFalse($this->regole->scaduto($scadenza, new DateTimeImmutable('2026-12-05 23:00')));
        self::assertTrue($this->regole->scaduto($scadenza, new DateTimeImmutable('2026-12-06')));
    }
}
