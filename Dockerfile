# Immagine dell'applicazione: PHP-FPM con le sole dipendenze di produzione.

# 1) Dipendenze di Composer, senza quelle di sviluppo (Whoops, PHPUnit, PHPStan).
FROM composer:2 AS dipendenze
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-scripts --no-autoloader
COPY src/ src/
RUN composer dump-autoload --no-dev --classmap-authoritative

# 2) Esecuzione.
FROM php:8.3-fpm-alpine
RUN docker-php-ext-install pdo_mysql opcache \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-my-biblio.ini"

WORKDIR /var/www/my-biblio
COPY --from=dipendenze /app/vendor/ vendor/
COPY bin/ bin/
COPY database/ database/
COPY public/ public/
COPY src/ src/
COPY views/ views/
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN mkdir -p var/log var/sessioni && chown -R www-data:www-data var && chmod +x /usr/local/bin/entrypoint

USER www-data
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]
