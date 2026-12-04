#!/bin/sh
# Prima di avviare PHP-FPM: aspetta il database e applica le migrazioni mancanti.
set -e

if [ "${MIGRAZIONI_ALL_AVVIO:-1}" = "1" ]; then
    tentativi=0
    until php -r 'new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT")?:3306), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));' 2>/dev/null; do
        tentativi=$((tentativi + 1))
        if [ "$tentativi" -ge 30 ]; then
            echo "Database non raggiungibile dopo 60 secondi." >&2
            exit 1
        fi
        sleep 2
    done
    php bin/migrate.php
fi

exec "$@"
