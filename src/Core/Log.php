<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Monolog\Processor\WebProcessor;
use Psr\Log\LoggerInterface;

/**
 * Il logger dell'applicazione. LOG_DESTINAZIONE=stderr (container) oppure un file (var/log/app.log).
 */
final class Log
{
    private static ?LoggerInterface $logger = null;

    public static function logger(): LoggerInterface
    {
        if (self::$logger === null) {
            $destinazione = Config::get('LOG_DESTINAZIONE', __DIR__ . '/../../var/log/app.log');
            $livello = Config::sviluppo() ? Level::Debug : Level::Info;
            $handler = new StreamHandler($destinazione === 'stderr' ? 'php://stderr' : (string) $destinazione, $livello);
            $handler->setFormatter(new LineFormatter("[%datetime%] %level_name%: %message% %context% %extra%\n", 'Y-m-d H:i:s', true, true));
            self::$logger = (new Logger('my-biblio'))->pushHandler($handler)->pushProcessor(new WebProcessor(null, ['url', 'http_method', 'ip']));
        }
        return self::$logger;
    }

    public static function imposta(LoggerInterface $logger): void
    {
        self::$logger = $logger;
    }
}
