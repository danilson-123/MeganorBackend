#!/bin/bash
source "$(dirname "$0")/config.sh"
source "$(dirname "$0")/includes/helpers.sh"

BACKUP_FILE="$1"

if [ -z "$BACKUP_FILE" ]; then
    echo "❗ Uso: ./restore_files.sh app_backup_2025-05-28_03-00-00.tar.gz"
    exit 1
fi

if [ ! -f "$BACKUP_DIR/$BACKUP_FILE" ]; then
    echo "❗ Arquivo não encontrado: $BACKUP_FILE"
    exit 1
fi

log "♻️ Restaurando arquivos da aplicação..."

tar -xzf "$BACKUP_DIR/$BACKUP_FILE" -C "$APP_DIR"

log "✅ Restauração de arquivos concluída com sucesso."
