#!/bin/bash
source "$(dirname "$0")/config.sh"
source "$(dirname "$0")/includes/helpers.sh"

log "🔁 Iniciando processo de backup..."

# Garantir diretórios
ensure_dir "$DB_BACKUP_DIR"
ensure_dir "$BACKUP_DIR/logs"

# === BACKUP DO BANCO ===
DATE=$(date +%F_%H-%M-%S)
BACKUP_NAME="db_backup_${DB_NAME}_$DATE.sql.gz"
BACKUP_PATH="$DB_BACKUP_DIR/$BACKUP_NAME"

log "📦 Realizando backup do banco de dados..."
mysqldump --no-tablespaces -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "$BACKUP_PATH"

if [ $? -eq 0 ]; then
    log "✅ Backup do banco criado: $BACKUP_NAME"
else
    log "❌ ERRO no backup do banco de dados"
    exit 1
fi

# === BACKUP DOS ARQUIVOS ===
bash "$(dirname "$0")/includes/backup_files.sh" || exit 1


# === LIMPEZA ===
bash "$(dirname "$0")/includes/cleanup.sh" || exit 1

# === UPLOAD PARA S3 (Opcional) ===
if [ "$USE_S3" = true ]; then
    log "☁️ Enviando backups para S3: $S3_BUCKET"
    aws s3 cp "$DB_BACKUP_DIR" "$S3_BUCKET/db" --recursive --profile "$AWS_PROFILE"
    aws s3 cp "$BACKUP_DIR" "$S3_BUCKET/files" --exclude "db/*" --recursive --profile "$AWS_PROFILE"
fi

log "🏁 Backup completo com sucesso."
