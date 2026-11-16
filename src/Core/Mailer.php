<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Invio delle email. Con MAIL_DRIVER=log (sviluppo) i messaggi finiscono in var/mail.log.
 */
final class Mailer
{
    public static function invia(string $a, string $oggetto, string $testo): void
    {
        if (Config::get('MAIL_DRIVER', 'log') === 'log') {
            $riga = sprintf("[%s] A: %s\nOggetto: %s\n\n%s\n%s\n", date('c'), $a, $oggetto, $testo, str_repeat('-', 60));
            file_put_contents(__DIR__ . '/../../var/mail.log', $riga, FILE_APPEND);
            return;
        }
        $m = new PHPMailer(true);
        $m->isSMTP();
        $m->Host = (string) Config::get('SMTP_HOST');
        $m->Port = (int) Config::get('SMTP_PORT', '587');
        $m->SMTPAuth = true;
        $m->Username = (string) Config::get('SMTP_USERNAME');
        $m->Password = (string) Config::get('SMTP_PASSWORD');
        $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $m->CharSet = 'UTF-8';
        $m->setFrom((string) Config::get('MAIL_FROM'), (string) Config::get('APP_NAME', 'My Biblio'));
        $m->addAddress($a);
        $m->Subject = $oggetto;
        $m->Body = $testo;
        $m->send();
    }
}
