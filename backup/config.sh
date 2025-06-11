#!/bin/bash

# === CONFIGURAÇÕES DO SISTEMA DE BACKUP ===

# Diretórios
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BACKUP_DIR="$APP_DIR/backup"
LOG_FILE="$BACKUP_DIR/logs/backup.log"
DB_BACKUP_DIR="$BACKUP_DIR/db"

# Banco de dados
[ -f "$APP_DIR/.env" ] && source "$APP_DIR/.env"

# Retenção de backups (em dias)
RETENTION_DAYS=7

# Upload para S3 (opcional)
USE_S3=false
S3_BUCKET="s3://nome-do-seu-bucket"
AWS_PROFILE="default"
