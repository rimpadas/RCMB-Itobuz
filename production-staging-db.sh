#!/usr/bin/env bash
set -euo pipefail

PRODUCTION_HOST="rcmb"
PRODUCTION_PATH="~/domains/rcmb.in/public_html"

STAGING_HOST="itobuz-hostinger"
STAGING_PATH="~/domains/rcmb.wordpress-studio.io/public_html"

LOCAL_DB_FILE="./db.sql"
STAGING_DB_FILE="db.sql"

confirm() {
  local prompt="$1"
  local response

  read -r -p "$prompt [y/N] " response

  case "$response" in
    [yY][eE][sS]|[yY])
      ;;
    *)
      rm "$LOCAL_DB_FILE"
      echo "Aborted."
      exit 1
      ;;
  esac
}

PRODUCTION_DB_FILE="$(
  ssh "$PRODUCTION_HOST" "cd $PRODUCTION_PATH && wp db export --porcelain"
)"

echo "Production database exported as: $PRODUCTION_DB_FILE"

rsync -avzh --progress \
  "$PRODUCTION_HOST:$PRODUCTION_PATH/$PRODUCTION_DB_FILE" \
  "$LOCAL_DB_FILE"

confirm "Upload $LOCAL_DB_FILE to staging as $STAGING_DB_FILE?"

rsync -avzh --progress \
  "$LOCAL_DB_FILE" \
  "$STAGING_HOST:$STAGING_PATH/$STAGING_DB_FILE"

confirm "Import $STAGING_DB_FILE into the staging database? This will overwrite staging database content."
ssh "$STAGING_HOST" "cd $STAGING_PATH && wp db import $STAGING_DB_FILE"
ssh "$STAGING_HOST" "cd $STAGING_PATH && /opt/alt/php82/usr/bin/php /usr/local/bin/wp search-replace rcmb.in rcmb.wordpress-studio.io"

rm "$LOCAL_DB_FILE"
