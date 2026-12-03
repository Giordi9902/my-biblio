<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Unit;

use MyBiblio\Domain\Isbn;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IsbnTest extends TestCase
{
    /** @return array<string, array{string, ?string}> */
    public static function casi(): array
    {
        return [
            'ISBN-13 pulito'          => ['9788845292613', '9788845292613'],
            'ISBN-13 con trattini'    => ['978-88-452-9261-3', '9788845292613'],
            'ISBN-13 con spazi'       => ['978 88 452 9261 3', '9788845292613'],
            'ISBN-10 convertito'      => ['0-306-40615-2', '9780306406157'],
            'ISBN-10 con X finale'    => ['0-8044-2957-X', '9780804429573'],
            'cifra di controllo errata' => ['9788845292614', null],
            'ISBN-10 errato'          => ['0306406153', null],
            'prefisso non 978/979'    => ['9778845292613', null],
            'testo qualunque'         => ['il nome della rosa', null],
            'vuoto'                   => ['', null],
        ];
    }

    #[DataProvider('casi')]
    public function testNormalizza(string $ingresso, ?string $atteso): void
    {
        self::assertSame($atteso, Isbn::normalizza($ingresso));
    }
}
