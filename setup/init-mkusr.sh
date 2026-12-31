#!/bin/sh
set -eu

: "${DB_NAME:?DB_NAME must be set}"
: "${DB_USER:?DB_USER must be set}"
: "${DB_PASSWORD:?DB_PASSWORD must be set}"
: "${MYSQL_ROOT_PASSWORD:?MYSQL_ROOT_PASSWORD must be set}"

DB_PASSWORD=$(printf '%s' "$DB_PASSWORD" | sed 's/\\/\\\\/g; s/'"'"'/\\&/g')
export DB_PASSWORD

envsubst '${DB_NAME} ${DB_USER} ${DB_PASSWORD}' < /setup/mkusr.sql \
    | MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql --protocol=socket -uroot
