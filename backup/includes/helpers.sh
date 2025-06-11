#!/bin/bash

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$LOG_FILE"
}

ensure_dir() {
    [ ! -d "$1" ] && mkdir -p "$1"
}
