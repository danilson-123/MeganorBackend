#!/bin/bash
source "$(dirname "$0")/../config.sh"
source "$(dirname "$0")/helpers.sh"

log "🗃️ Iniciando backup dos arquivos da aplicação..."

# Nome do arquivo de backup
DATE=$(date +%F_%H-%M-%S)
APP_BACKUP_FILE="$BACKUP_DIR/app_backup_$DATE.tar.gz"

# Gerar backup com exclusões de pastas grandes ou desnecessárias
tar -czf "$APP_BACKUP_FILE" \
  --exclude="app_backup_*.tar.gz" \
  --exclude="vendor" \
  --exclude="node_modules" \
  --exclude="backup" \
  --exclude="runtime/cache" \
  --exclude=".git" \
  -C "$APP_DIR" .

if [ $? -eq 0 ]; then
    log "✅ Backup dos arquivos da aplicação concluído: $APP_BACKUP_FILE"
else
    log "❌ Falha no backup dos arquivos da aplicação"
    exit 1
fi
