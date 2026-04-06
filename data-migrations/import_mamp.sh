#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SQL_FILE="${SCRIPT_DIR}/schoolhub_full_mysql.sql"

MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
MYSQL_PORT="${MYSQL_PORT:-8889}"
MYSQL_USER="${MYSQL_USER:-root}"
MYSQL_PASSWORD="${MYSQL_PASSWORD:-root}"
MAMP_BRANCH_FILE="/Applications/MAMP/tmp/mysql/.mysqlBranch"

if [[ ! -f "${SQL_FILE}" ]]; then
  echo "SQL file not found: ${SQL_FILE}" >&2
  exit 1
fi

if [[ -f "${MAMP_BRANCH_FILE}" ]]; then
  MAMP_BRANCH="$(cat "${MAMP_BRANCH_FILE}")"
else
  MAMP_BRANCH="80"
fi

if [[ "${MAMP_BRANCH}" != "57" && "${MAMP_BRANCH}" != "80" ]]; then
  MAMP_BRANCH="80"
fi

MAMP_MYSQL="/Applications/MAMP/Library/bin/mysql${MAMP_BRANCH}/bin/mysql"
MYSQL_BIN="${MYSQL_BIN:-}"

if [[ -z "${MYSQL_BIN}" ]]; then
  if [[ -x "${MAMP_MYSQL}" ]]; then
    MYSQL_BIN="${MAMP_MYSQL}"
  elif command -v mysql >/dev/null 2>&1; then
    MYSQL_BIN="$(command -v mysql)"
  else
    echo "No mysql client found. Set MYSQL_BIN=/path/to/mysql and retry." >&2
    exit 1
  fi
fi

echo "Importing ${SQL_FILE} to MySQL ${MYSQL_HOST}:${MYSQL_PORT} as ${MYSQL_USER}..."
"${MYSQL_BIN}" -h"${MYSQL_HOST}" -P"${MYSQL_PORT}" -u"${MYSQL_USER}" -p"${MYSQL_PASSWORD}" < "${SQL_FILE}"
echo "Import completed."
