<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Unit;

use MyBiblio\Domain\ValidatoreLibro;
use PHPUnit\Framework\TestCase;

final class ValidatoreLibroTest extends TestCase
{
    /** @return array<string, mixed> */
    private function libroValido(): array
    {
        return [
            'titolo' => '  Il nome della rosa ',
            'isbn' => '978-88-452-9261-3',
            'anno' => '1980',
            'contributi' => [['autore_id' => '1', 'ruolo_id' => '1']],
            'copia' => ['codice_inventario' => 'INV-0012', 'collocazione_id' => '1', 'stato_conservazione_id' => '2'],
        ];
    }

    public function testUnLibroValidoVieneNormalizzato(): void
    {
        $v = new ValidatoreLibro();
        $dati = $v->valida($this->libroValido(), true);
        self::assertSame([], $v->errori());
        self::assertSame('Il nome della rosa', $dati['libro']['titolo']);
        self::assertSame('9788845292613', $dati['libro']['isbn']);
        self::assertSame(1980, $dati['libro']['anno']);
        self::assertSame([['autore_id' => 1, 'ruolo_id' => 1]], $dati['contributi']);
        self::assertSame(1, $dati['copia']['collocazione_id']);
    }

    public function testTitoloEAutoreSonoObbligatori(): void
    {
        $v = new ValidatoreLibro();
        $v->valida(['titolo' => ' ', 'contributi' => []], false);
        self::assertArrayHasKey('titolo', $v->errori());
        self::assertSame('Indica almeno un autore.', $v->errori()['contributi']);
    }

    public function testIsbnSbagliato(): void
    {
        $v = new ValidatoreLibro();
        $v->valida(['isbn' => '9788845292614'] + $this->libroValido(), true);
        self::assertArrayHasKey('isbn', $v->errori());
    }

    public function testStessoAutoreConStessoRuoloDueVolte(): void // RD-06
    {
        $v = new ValidatoreLibro();
        $in = $this->libroValido();
        $in['contributi'][] = ['autore_id' => 1, 'ruolo_id' => 1];
        $v->valida($in, true);
        self::assertStringContainsString('due volte', $v->errori()['contributi']);
    }

    public function testStessoAutoreConRuoliDiversiVaBene(): void
    {
        $v = new ValidatoreLibro();
        $in = $this->libroValido();
        $in['contributi'][] = ['autore_id' => 1, 'ruolo_id' => 2];
        $v->valida($in, true);
        self::assertSame([], $v->errori());
    }

    public function testAnnoFuoriIntervallo(): void
    {
        $v = new ValidatoreLibro();
        $v->valida(['anno' => '1200'] + $this->libroValido(), true);
        self::assertArrayHasKey('anno', $v->errori());
    }

    public function testLaCopiaEObbligatoriaSoloAllaCreazione(): void
    {
        $v = new ValidatoreLibro();
        $in = $this->libroValido();
        unset($in['copia']);
        $v->valida($in, false);
        self::assertSame([], $v->errori());
        $v->valida($in, true);
        self::assertArrayHasKey('copia.codice_inventario', $v->errori());
    }
}
