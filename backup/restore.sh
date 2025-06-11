#!/bin/bash
source "$(dirname "$0")/config.sh"
source "$(dirname "$0")/includes/helpers.sh"

BACKUP_FILE="$1"

if [ -z "$BACKUP_FILE" ]; then
    echo "❗ Uso: $0 nome_do_arquivo.sql.gz"
    exit 1
fi

if [ ! -f "$DB_BACKUP_DIR/$BACKUP_FILE" ]; then
    echo "❗ Arquivo não encontrado: $DB_BACKUP_DIR/$BACKUP_FILE"
    exit 1
fi

log "♻️ Restaurando banco a partir de: $BACKUP_FILE"
gunzip < "$DB_BACKUP_DIR/$BACKUP_FILE" | mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"

log "✅ Restauração concluída."
