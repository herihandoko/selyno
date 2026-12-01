#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
[ -f .env ] || { echo 'Copy .env.docker.example to .env and configure passwords first'; exit 1; }
docker compose config --quiet
docker info >/dev/null
mkdir -p src
if [ -f src/artisan ]; then echo 'Existing Laravel detected. Bootstrap is fresh-install only; use validate-runtime.sh for existing installs.'; exit 1; fi
if [ -n "$(ls -A src)" ]; then echo 'src is not empty; inspect before retrying.'; exit 1; fi
docker compose build app
run() { docker compose run --rm --no-deps -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer app "$@"; }
run composer create-project laravel/laravel . '^12.0' --no-interaction
run composer require 'filament/filament:^4.0' --no-interaction
run composer require 'spatie/laravel-permission:^6.0' --no-interaction
run php artisan vendor:publish --provider='Spatie\Permission\PermissionServiceProvider' --no-interaction
run php artisan filament:install --panels --no-interaction
cp -R overlay/. src/
# Configure the generated Filament panel without replacing its middleware.
run php -r '$p="app/Providers/Filament/AdminPanelProvider.php"; $s=file_get_contents($p); $needle="->id(\x27admin\x27)"; if (!str_contains($s,$needle)) {fwrite(STDERR,"Unexpected panel provider structure\n");exit(1);} $s=str_replace($needle,$needle."\n            ->brandName(\x27SELYNO Labs\x27)\n            ->favicon(asset(\x27images/favicon.png\x27))",$s); file_put_contents($p,$s);'
run php -r '$p="bootstrap/providers.php"; $s=file_get_contents($p); $s=str_replace("return [", "return [\n    \\App\\Providers\\SelynoAuthorizationServiceProvider::class,", $s); file_put_contents($p,$s);' 
printf '%s\n' '<?php' "require __DIR__.'/selyno-auth.php';" "require __DIR__.'/selyno-public.php';" > src/routes/web.php
# Local bind mount: FPM worker and host CLI need write access. Never use this in production.
chmod -R a+rwX src/storage src/bootstrap/cache
run php artisan key:generate --no-interaction
docker compose up -d --wait mysql redis
run php artisan migrate --force
run php artisan db:seed --class=CatalogSeeder --force
run php artisan storage:link
run php artisan db:seed --class=RbacSeeder --force
run php artisan selyno:admin
docker compose up -d --build app nginx queue scheduler
# Runtime smoke test deferred by owner; run scripts/validate-runtime.sh during QA.
