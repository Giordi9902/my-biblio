<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Unit;

use MyBiblio\Http\Sessione;
use PHPUnit\Framework\TestCase;

final class SessioneTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = ['utente' => ['id' => 2, 'nome' => 'Anna', 'ruolo' => 'admin'], 'csrf' => 'abc'];
    }

    public function testUnCambioDiRuoloValeSubito(): void
    {
        Sessione::allinea(['id' => 2, 'nome' => 'Anna', 'ruolo' => 'base', 'attivo' => 1]);

        self::assertSame('base', Sessione::ruolo());
        self::assertSame(2, Sessione::idUtente());
    }

    public function testUnUtenteDisattivatoTornaAnonimo(): void
    {
        Sessione::allinea(['id' => 2, 'nome' => 'Anna', 'ruolo' => 'admin', 'attivo' => 0]);

        self::assertNull(Sessione::utente());
        self::assertNull(Sessione::ruolo());
        self::assertSame('abc', $_SESSION['csrf']); // il resto della sessione resta
    }

    public function testUnUtenteCancellatoTornaAnonimo(): void
    {
        Sessione::allinea(null);

        self::assertNull(Sessione::utente());
    }

    public function testUnVisitatoreAnonimoNonCambia(): void
    {
        $_SESSION = [];
        Sessione::allinea(null);

        self::assertSame([], $_SESSION);
    }
}
