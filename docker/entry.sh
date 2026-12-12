#!/bin/bash
set -e
PGBIN=$(ls -d /usr/lib/postgresql/*/bin)
PGDATA=/var/lib/postgresql/data
mkdir -p $PGDATA && chown postgres $PGDATA
[ -f $PGDATA/PG_VERSION ] || gosu postgres $PGBIN/initdb -D $PGDATA -A trust
gosu postgres $PGBIN/pg_ctl -D $PGDATA -l /tmp/pg.log -w start
gosu postgres psql -tc "SELECT 1 FROM pg_roles WHERE rolname='xavicrip'" | grep -q 1 || gosu postgres psql -c "CREATE ROLE xavicrip SUPERUSER LOGIN"
gosu postgres psql -tc "SELECT 1 FROM pg_database WHERE datname='gimnasio_db'" | grep -q 1 || gosu postgres createdb -O xavicrip gimnasio_db
psql -U xavicrip -d gimnasio_db -q -f /app/database/schema.sql
exec php -S 0.0.0.0:8000 -t /app/public
