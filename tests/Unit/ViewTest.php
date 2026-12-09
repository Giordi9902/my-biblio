<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Unit;

use MyBiblio\Core\View;
use PHPUnit\Framework\TestCase;

final class ViewTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = []; // il form include il campo del token CSRF
    }

    public function testUnaVariabileDellaVistaPuoChiamarsiDati(): void
    {
        $html = View::render('auth/registrazione', [
            'titolo' => 'Registrati',
            'dati'   => ['nome' => 'Anna', 'cognome' => 'Rossi', 'email' => 'anna@'],
            'errori' => ['email' => 'Inserisci un indirizzo email valido.'],
        ], null);

        self::assertStringContainsString('name="nome" type="text" value="Anna"', $html);
        self::assertStringContainsString('name="cognome" type="text" value="Rossi"', $html);
        self::assertStringContainsString('name="email" type="email" value="anna@"', $html);
    }

    public function testIValoriVengonoEscapati(): void
    {
        $html = View::render('auth/registrazione', [
            'titolo' => 'Registrati',
            'dati'   => ['nome' => '"><script>', 'cognome' => '', 'email' => ''],
            'errori' => [],
        ], null);

        self::assertStringContainsString('value="&quot;&gt;&lt;script&gt;"', $html);
        self::assertStringNotContainsString('"><script>', $html);
    }
}
