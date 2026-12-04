#!/usr/bin/env sh
# Backup del database con mysqldump, compresso, conservato per 14 giorni.
# Da cron, sul server (vedi docs/deploy.md):
#   15 3 * * *  /percorso/my-biblio/bin/backup.sh >> /percorso/my-biblio/var/log/backup.log 2>&1
set -eu
cd "$(dirname "$0")/.."
DESTINAZIONE="${BACKUP_DIR:-$PWD/var/backup}"
GIORNI="${BACKUP_GIORNI:-14}"
mkdir -p "$DESTINAZIONE"
FILE="$DESTINAZIONE/biblio-$(date +%Y%m%d-%H%M%S).sql.gz"

docker compose exec -T db sh -c 'mysqldump --single-transaction --routines --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' \
    | gzip > "$FILE"

find "$DESTINAZIONE" -name 'biblio-*.sql.gz' -mtime +"$GIORNI" -delete
echo "$(date '+%F %T') backup creato: $FILE ($(du -h "$FILE" | cut -f1))"
