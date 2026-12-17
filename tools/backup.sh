#!/usr/bin/env bash
# Zaxira nusxa: baza (mysqldump) + yuklangan fayllar (storage/uploads).
# Ishlatish:  bash tools/backup.sh            (root paroli so'raladi)
#             PFLAG= bash tools/backup.sh     (parolsiz root, masalan Linux socket)
#             DB_USER=root DB_NAME=tezkorxabar bash tools/backup.sh
set -euo pipefail
cd "$(dirname "$0")/.."
DB_USER="${DB_USER:-root}"
DB_NAME="${DB_NAME:-tezkorxabar}"
STAMP="$(date +%Y%m%d_%H%M%S)"
OUT="backups/$STAMP"
mkdir -p "$OUT"
DUMP="$(command -v mysqldump || command -v mariadb-dump)"
"$DUMP" -u "$DB_USER" ${PFLAG--p} --single-transaction --routines --default-character-set=utf8mb4 \
        --databases "$DB_NAME" > "$OUT/database.sql"
tar -czf "$OUT/uploads.tar.gz" -C storage uploads
echo "Zaxira tayyor: $OUT"
ls -lh "$OUT"
