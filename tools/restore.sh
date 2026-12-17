#!/usr/bin/env bash
# Zaxiradan tiklash. Ishlatish:  bash tools/restore.sh backups/20261217_120000
set -euo pipefail
cd "$(dirname "$0")/.."
SRC="${1:?Zaxira papkasini koʻrsating, masalan: backups/20261217_120000}"
DB_USER="${DB_USER:-root}"
[ -f "$SRC/database.sql" ] || { echo "$SRC/database.sql topilmadi"; exit 1; }
read -r -p "Joriy baza va fayllar zaxiradagi holat bilan almashtiriladi. Davom etasizmi? (ha/yoʻq) " ans
[ "$ans" = "ha" ] || { echo "Bekor qilindi."; exit 0; }
CLI="$(command -v mysql || command -v mariadb)"
"$CLI" -u "$DB_USER" ${PFLAG--p} --default-character-set=utf8mb4 < "$SRC/database.sql"
rm -rf storage/uploads && tar -xzf "$SRC/uploads.tar.gz" -C storage
echo "Tiklandi: $SRC"
