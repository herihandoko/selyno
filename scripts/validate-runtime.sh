#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
docker compose config --quiet
docker compose ps
run() { docker compose exec -T app "$@"; }
run php -v
run composer check-platform-reqs
run php artisan migrate:status
run php artisan route:list --path=admin
run php artisan selyno:doctor
docker compose exec -T nginx nginx -t
docker compose exec -T redis redis-cli ping
port=$(docker compose port nginx 80 | sed 's/.*://')
for path in /up /admin/login; do
  curl --fail --silent --show-error --retry 5 --retry-connrefused --max-time 15 "http://127.0.0.1:${port}${path}" >/dev/null
  echo "HTTP OK: $path"
done
echo 'Automated smoke checks passed. Manual admin login and CRUD still required.'
