#!/bin/sh
# Apply database migrations, then start the web server.
#
# Vercel runs this on every cold start, not once per deployment, and several
# instances can start at the same time. "migrate --isolated" takes an atomic
# cache lock so only one instance applies the migrations while the others move
# straight on; the lock lives in the cache_locks table, so it is shared between
# instances rather than being per-container.
#
# A failed migration stops the instance instead of serving an application whose
# code expects a schema the database does not have. The error appears in the
# Vercel runtime logs, since LOG_CHANNEL is stderr.
set -e

if php artisan migrate:status >/dev/null 2>&1; then
    php artisan migrate --force --isolated
else
    # No migrations table yet, so there is no cache_locks table to lock against
    # and nothing for a concurrent instance to conflict over.
    echo "entrypoint: database not initialised, running the first migration" >&2
    php artisan migrate --force
fi

exec frankenphp run --config /etc/caddy/Caddyfile
