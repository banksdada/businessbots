#!/usr/bin/env bash
# Scheduled off-server database backup (global_test.md #9).
#
# Usage (Coolify scheduled command / cron, nightly):
#   bash scripts/backup-db.sh
# Env: PGHOST PGPORT PGDATABASE PGUSER PGPASSWORD (or DATABASE_URL),
#      BACKUP_DIR (default ./storage/app/backups),
#      BACKUP_RCLONE_REMOTE (e.g. r2:backups/sorted — set to ship off-server),
#      BACKUP_RETENTION_DAYS (default 14, local copies)
#
# Restore drill:
#   createdb -h "$PGHOST" "${PGDATABASE}_test"
#   pg_restore -h "$PGHOST" -d "${PGDATABASE}_test" "$BACKUP_DIR/latest.dump"
#   psql -h "$PGHOST" -d "${PGDATABASE}_test" -c "SELECT count(*) FROM users;"
set -euo pipefail
cd "$(dirname "$0")/.."

BACKUP_DIR="${BACKUP_DIR:-storage/app/backups}"
RETENTION_DAYS="${BACKUP_RETENTION_DAYS:-14}"
mkdir -p "$BACKUP_DIR"

STAMP="$(date +%Y%m%d-%H%M%S)"
OUT="$BACKUP_DIR/backup-$STAMP.dump"

pg_dump --format=custom --no-owner --file="$OUT"
ln -sf "$(basename "$OUT")" "$BACKUP_DIR/latest.dump"
echo "backup written: $OUT ($(du -h "$OUT" | cut -f1))"

if [ -n "${BACKUP_RCLONE_REMOTE:-}" ]; then
  rclone copy "$OUT" "$BACKUP_RCLONE_REMOTE" --include "backup-*.dump"
  echo "off-server copy: $BACKUP_RCLONE_REMOTE"
else
  echo "WARNING: BACKUP_RCLONE_REMOTE unset — backup is ON this server only." >&2
fi

# Local retention.
find "$BACKUP_DIR" -name 'backup-*.dump' -mtime +"$RETENTION_DAYS" -delete
