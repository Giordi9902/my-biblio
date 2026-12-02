<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use Closure;
use LogicException;
use MyBiblio\Domain\RegolePrestito;
use MyBiblio\Domain\ServizioPrestiti;
use MyBiblio\Repository\AnagraficaRepository;
use MyBiblio\Repository\CopiaRepository;
use MyBiblio\Repository\LibroRepository;
use MyBiblio\Repository\PrestitoRepository;
use MyBiblio\Repository\RichiestaRepository;
use MyBiblio\Repository\TokenRepository;
use MyBiblio\Repository\UtenteRepository;
use PDO;

/**
 * Il punto in cui gli oggetti vengono costruiti e collegati fra loro (composition root).
 * Ogni servizio è creato alla prima richiesta e poi riusato per tutta la richiesta HTTP.
 */
final class Container
{
    private static ?self $app = null;

    /** @var array<string, object> */
    private array $istanze = [];

    /** @param Closure(): PDO $creaPdo */
    public function __construct(private readonly Closure $creaPdo, private readonly ?RegolePrestito $regole = null)
    {
    }

    public static function imposta(self $container): void
    {
        self::$app = $container;
    }

    public static function app(): self
    {
        return self::$app ?? throw new LogicException('Container non impostato: chiama Container::imposta() all\'avvio.');
    }

    public function pdo(): PDO
    {
        return $this->una('pdo', fn () => ($this->creaPdo)());
    }

    public function libri(): LibroRepository
    {
        return $this->una(LibroRepository::class, fn () => new LibroRepository($this->pdo()));
    }

    public function copie(): CopiaRepository
    {
        return $this->una(CopiaRepository::class, fn () => new CopiaRepository($this->pdo()));
    }

    public function anagrafiche(): AnagraficaRepository
    {
        return $this->una(AnagraficaRepository::class, fn () => new AnagraficaRepository($this->pdo()));
    }

    public function utenti(): UtenteRepository
    {
        return $this->una(UtenteRepository::class, fn () => new UtenteRepository($this->pdo()));
    }

    public function token(): TokenRepository
    {
        return $this->una(TokenRepository::class, fn () => new TokenRepository($this->pdo()));
    }

    public function prestiti(): PrestitoRepository
    {
        return $this->una(PrestitoRepository::class, fn () => new PrestitoRepository($this->pdo()));
    }

    public function richieste(): RichiestaRepository
    {
        return $this->una(RichiestaRepository::class, fn () => new RichiestaRepository($this->pdo()));
    }

    public function regolePrestito(): RegolePrestito
    {
        return $this->regole ?? $this->una(RegolePrestito::class, fn () => new RegolePrestito(
            (int) Config::get('PRESTITO_GIORNI', '30'),
            (int) Config::get('PRESTITO_MASSIMO', '3'),
        ));
    }

    public function servizioPrestiti(): ServizioPrestiti
    {
        return $this->una(ServizioPrestiti::class, fn () => new ServizioPrestiti($this->pdo(), $this->regolePrestito()));
    }

    /**
     * @template T of object
     * @param Closure(): T $crea
     * @return T
     */
    private function una(string $chiave, Closure $crea): object
    {
        /** @var T */
        return $this->istanze[$chiave] ??= $crea();
    }
}
