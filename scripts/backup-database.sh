#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"
mkdir -p storage/app/backups
STAMP="$(date +%Y%m%d_%H%M%S)"

# Load the configured Laravel environment without printing secrets.
if [[ -f .env ]]; then
  set -a
  # shellcheck disable=SC1091
  source <(grep -E '^(DB_CONNECTION|DB_HOST|DB_PORT|DB_DATABASE|DB_USERNAME|DB_PASSWORD)=' .env | sed 's/\r$//')
  set +a
fi

case "${DB_CONNECTION:-sqlite}" in
  sqlite)
    DB_FILE="${DB_DATABASE:-database/database.sqlite}"
    [[ "$DB_FILE" = /* ]] || DB_FILE="$ROOT/$DB_FILE"
    [[ -f "$DB_FILE" ]] || { echo "SQLite database not found: $DB_FILE" >&2; exit 1; }
    cp "$DB_FILE" "storage/app/backups/database_${STAMP}.sqlite"
    ;;
  mysql|mariadb)
    command -v mysqldump >/dev/null || { echo "mysqldump is required for MySQL backups." >&2; exit 1; }
    MYSQL_PWD="${DB_PASSWORD:-}" mysqldump \
      --host="${DB_HOST:-127.0.0.1}" --port="${DB_PORT:-3306}" \
      --user="${DB_USERNAME:-root}" --single-transaction --routines --triggers \
      "${DB_DATABASE:?DB_DATABASE is required}" > "storage/app/backups/database_${STAMP}.sql"
    ;;
  *)
    echo "Unsupported DB_CONNECTION '${DB_CONNECTION:-}'. Use sqlite or mysql/mariadb." >&2
    exit 1
    ;;
esac

chmod 600 storage/app/backups/database_"${STAMP}".*
echo "Database backup created in storage/app/backups/"
