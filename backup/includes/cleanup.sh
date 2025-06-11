#!/bin/bash
source "$(dirname "$0")/../config.sh"
source "$(dirname "$0")/helpers.sh"

log "🧹 Limpando backups com mais de $RETENTION_DAYS dias..."
find "$DB_BACKUP_DIR" -type f -mtime +$RETENTION_DAYS -exec rm -f {} \;
