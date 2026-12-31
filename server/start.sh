#!/bin/bash
# Keeps the portal running; cron calls this every minute, and it does nothing while the lock is held.
B=$(cd "$(dirname "$0")/../.." && pwd)
cd "$B/airavata-django-portal" || exit 1
SCRIPT_NAME=/django exec flock -n "$B/start.lock" "$B/venv/bin/gunicorn" --workers 1 --threads 8 --timeout 300 \
  --umask 0022 --bind "unix:$B/portal.sock" --log-file "$B/portal.log" django_airavata.wsgi
