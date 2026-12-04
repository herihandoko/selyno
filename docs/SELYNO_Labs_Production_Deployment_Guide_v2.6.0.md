# SELYNO Labs --- Production Deployment Guide v2.6.0

Baseline: 4 Desember 2026 \| Ubuntu 24.04 \| Deployment manual via Git + Docker Compose

## 0. Status dan aturan

-   [x] 9.1 Audit lokal (pemeriksaan lanjutan di bawah)
-   [x] 9.2 Direktori production
-   [x] 9.3 Git clone main, commit 21cd8e7
-   [ ] 9.4 Environment dan konfigurasi production
-   [ ] 9.5 Build dan dependency
-   [ ] 9.6 Database
-   [ ] 9.7 Storage dan permission
-   [ ] 9.8 Admin
-   [ ] 9.9 Queue dan scheduler
-   [ ] 9.10 SMTP
-   [ ] 9.11 Reverse proxy
-   [ ] 9.12 Security
-   [ ] 9.13 SEO dan analytics
-   [ ] 9.14 UAT
-   [ ] 9.15 Finalisasi

Server `selyno-prod-01`, user ubuntu, 2 vCPU, RAM aktual 3.6 GiB, swap 1.9 GiB, disk tersedia 48 GB saat audit. Domain selyno.com, Cloudflare Full (strict), TLS Certbot sudah tersedia. Host Nginx masih melayani Coming Soon. Source lokal `~/Sites/selyno`, Laravel 12.74.0, PHP 8.4.28, Filament 4.17.2, MySQL lokal 9.6.0 native Mac, 17 migration Ran. Target MySQL 8.4 LTS dan Redis 7. Repository public. Backup UI sudah dikeluarkan dari commit terbaru, bukan dari history.

**Asumsi panduan:** pindahkan data lokal, gunakan image production immutable dengan volume storage bersama. Ini rancangan baru, belum diuji pada source lengkap atau VPS. Jangan lanjut bila gate gagal. Jangan gunakan `down -v`, `migrate:fresh`, `bootstrap.sh`, `chmod -R 777`, atau `composer update`. Jangan menyalin vendor Mac, `.env` lokal, atau data directory MySQL. Jangan paste password/key ke chat. Backup manual tetap wajib meskipun backup otomatis ditunda.

## 9.4 --- Production configuration

### 9.4.1 Audit terakhir (VPS)

``` bash
cd /opt/selyno/platform
git status --short
git log -1 --oneline
cat .env.docker.example src/.env.example
cat src/config/selyno.php src/bootstrap/app.php
cat src/config/mail.php
cat src/composer.json
grep -R -nE 'viteTheme|Vite::|Vite\(|@vite' src/app src/resources/views || true
grep -n welcome src/routes/*.php || true
ls -la src/public
```

Gate: periksa custom env, composer scripts, routes dan provider. Jika Vite hanya welcome yang tidak dipakai, skip Node. Jika ada Vite aktif, buat package-lock di Mac (`cd src && npm install --package-lock-only`), review dan commit; gunakan Node 22 versi yang memenuhi Vite 7, `npm ci && npm run build` di build stage atau CI, salin public/build ke kedua image. Jangan skip jika manifest diperlukan. Periksa assets custom, upload, symlink, dan disk storage di Mac. Audit secret history dengan Gitleaks (install dari distribusi resmi, `gitleaks git --redact .` sesuai versi); scan juga backup/arsip yang pernah di-commit. Rotasi secret yang pernah bocor, private repo disarankan; mengubah visibility tidak membatalkan kebocoran sebelumnya.

### 9.4.2 Buat env production (VPS)

``` bash
cd /opt/selyno/platform
umask 077
test ! -e .env && cp .env.docker.example .env
chmod 600 .env
openssl rand -hex 32
openssl rand -hex 32
nano .env
```

Gunakan dua password berbeda dari openssl untuk DB_PASSWORD dan DB_ROOT_PASSWORD. Edit template, jangan duplikasi key. Isi berikut, pertahankan custom variable yang benar-benar digunakan config. Placeholder wajib diganti. APP_KEY lama diperlukan bila memindahkan encrypted data; lihat langkah berikut.

``` dotenv
APP_NAME="SELYNO Labs"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://selyno.com
APP_PORT=8080
APP_KEY=REPLACE_SECURELY
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
TZ=Asia/Jakarta
LOG_CHANNEL=stderr
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=db_selyno
DB_USERNAME=selyno
DB_PASSWORD=REPLACE_DB_PASSWORD
DB_ROOT_PASSWORD=REPLACE_ROOT_PASSWORD
CACHE_STORE=redis
SESSION_DRIVER=redis
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
QUEUE_CONNECTION=redis
REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null
MAIL_MAILER=log
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_FROM_ADDRESS=hello@selyno.com
MAIL_FROM_NAME="SELYNO Labs"
SELYNO_EMAIL_AUTOMATION=false
SELYNO_EMAIL_DAILY_LIMIT=100
```

Gunakan nama flag indexing/IndexNow/Turnstile yang ditemukan pada config/selyno.php; nonaktifkan indexing, outbound automation dan IndexNow sampai UAT. Timezone Laravel cek config/app.php (TZ saja tidak menjamin timezone Laravel). Jangan set SESSION_DOMAIN kecuali diperlukan.

**APP_KEY:** untuk database existing, ambil key efektif dari environment Mac secara privat (jangan kirim output ke chat): `docker compose exec app php artisan tinker --execute="echo config('app.key');"`. Masukkan ke .env VPS via editor SSH. Jika database baru dan tidak ada encrypted data, buat `printf 'base64:'; openssl rand -base64 32`. Jangan generate ulang key setelah import. Jika key lama pernah bocor, perlu rencana re-enkripsi/rotasi sebelum launch. Root .env adalah sumber tunggal runtime; jangan copy ke src/.env. Jangan cache config saat image build.

### 9.4.3 File build context

Buat file `.dockerignore` di root (merge jika sudah ada):

``` text
.git
.github
.env
.env.*
**/.env
**/.env.*
**/vendor
**/node_modules
**/storage/logs/*
**/storage/framework/cache/*
**/storage/framework/sessions/*
**/storage/framework/views/*
**/bootstrap/cache/*.php
**/storage/*.key
**/storage/app/**
.ui-backups
backups
*.sql
*.sql.gz
*.zip
```

Jangan masukkan secret ke build context. Jika storage/app berisi asset yang memang bagian source, audit dan pindahkan terpisah.

### 9.4.4 Production Dockerfile

Buat `docker/php/Dockerfile.prod` berikut. Base image mengikuti stack lokal; pin digest/versi setelah validasi. Composer scripts dijalankan sebagai www-data; review scripts dulu, jika memerlukan DB, pindahkan script terkait ke tahap runtime.

``` dockerfile
FROM php:8.4-fpm-bookworm AS app
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libonig-dev libxml2-dev libzip-dev libicu-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j2 pcntl pdo_mysql mbstring dom xml xmlwriter bcmath intl zip gd opcache \
    && pecl install redis && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY --chown=www-data:www-data src/ ./
COPY docker/php/production.ini /usr/local/etc/php/conf.d/zz-production.ini
COPY docker/php/production-fpm.conf /usr/local/etc/php-fpm.d/zz-production.conf
RUN mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
ENV COMPOSER_HOME=/tmp/composer
RUN composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction \
    && composer check-platform-reqs --no-dev
RUN if [ ! -e public/storage ] && [ ! -L public/storage ]; then ln -s ../storage/app/public public/storage; fi
EXPOSE 9000
CMD ["php-fpm"]

FROM nginx:stable-alpine AS web
COPY --from=app /var/www/html/public /var/www/html/public
COPY docker/nginx/production.conf /etc/nginx/conf.d/default.conf
```

`docker/php/production.ini`:

``` ini
expose_php=Off
memory_limit=256M
upload_max_filesize=20M
post_max_size=24M
max_execution_time=60
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

`docker/php/production-fpm.conf`:

``` ini
[www]
pm=ondemand
pm.max_children=3
pm.process_idle_timeout=10s
pm.max_requests=500
clear_env=no
catch_workers_output=yes
```

### 9.4.5 Docker Nginx

Copy `cp docker/nginx/default.conf docker/nginx/production.conf`. Pertahankan routing, CSP report-only dan header existing. Ubah client_max_body_size menjadi 24m. Hapus `error_page 404 /index.php;` agar 404 asset/PHP tidak diubah menjadi eksekusi Laravel. Pada location `= /index.php`, setelah `include fastcgi_params;` tambahkan `fastcgi_param HTTP_X_FORWARDED_PROTO $http_x_forwarded_proto;` hanya jika belum diteruskan oleh config existing. Host proxy wajib overwrite header. Jangan aktifkan cache HTML/admin. Nginx image stable perlu review security tag sebelum build.

### 9.4.6 Compose production standalone

Buat `compose.prod.yaml`. Selalu gunakan `-f compose.prod.yaml` (bukan merge dengan compose development). Volume baru khusus production. Batas RAM awal perlu diukur; jangan menjalankan build dan workload berat bersamaan.

``` yaml
name: selyno-prod
x-runtime: &runtime
  image: selyno-app:production
  restart: unless-stopped
  working_dir: /var/www/html
  env_file: .env
  volumes:
    - storage:/var/www/html/storage
  networks: [backend]
  depends_on:
    mysql:
      condition: service_healthy
    redis:
      condition: service_healthy
services:
  app:
    <<: *runtime
    build:
      context: .
      dockerfile: docker/php/Dockerfile.prod
      target: app
    mem_limit: 768m
  queue:
    <<: *runtime
    command: [php, artisan, 'queue:work', redis, '--sleep=3', '--tries=3', '--timeout=90', '--max-time=3600', '--memory=192']
    stop_grace_period: 110s
    mem_limit: 384m
  scheduler:
    <<: *runtime
    command: [php, artisan, 'schedule:work']
    mem_limit: 256m
  nginx:
    image: selyno-web:production
    build:
      context: .
      dockerfile: docker/php/Dockerfile.prod
      target: web
    restart: unless-stopped
    ports: ['127.0.0.1:8080:80']
    volumes:
      - storage:/var/www/html/storage:ro
    networks: [backend]
    depends_on: [app]
    mem_limit: 128m
  mysql:
    image: mysql:8.4
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: ${DB_DATABASE:?required}
      MYSQL_USER: ${DB_USERNAME:?required}
      MYSQL_PASSWORD: ${DB_PASSWORD:?required}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD:?required}
    command: ['--innodb-buffer-pool-size=256M', '--max-connections=40']
    volumes:
      - mysql_data:/var/lib/mysql
    networks: [backend]
    mem_limit: 1024m
    healthcheck:
      test: ['CMD-SHELL', 'mysqladmin ping -h 127.0.0.1 --silent']
      interval: 10s
      timeout: 5s
      retries: 20
      start_period: 30s
  redis:
    image: redis:7-alpine
    restart: unless-stopped
    command: [redis-server, '--appendonly', 'yes', '--maxmemory', '128mb', '--maxmemory-policy', noeviction]
    volumes:
      - redis_data:/data
    networks: [backend]
    mem_limit: 256m
    healthcheck:
      test: [CMD, redis-cli, ping]
      interval: 5s
      timeout: 3s
      retries: 12
volumes:
  storage:
  mysql_data:
  redis_data:
networks:
  backend:
    driver: bridge
```

Redis noeviction menjaga queue/session dari eviction diam-diam, tetapi write akan gagal jika penuh; monitor memory. DB_ROOT_PASSWORD tidak perlu masuk container Laravel: setelah konfigurasi awal, pisahkan env runtime dari env Compose (buat file runtime ignored, permission 600, hanya variabel aplikasi; ubah env_file) sebelum launch. Network backend tidak publish DB/Redis/FPM. Nginx master default image masih root; hardening non-root web dapat dilakukan setelah pengujian. PHP runtime non-root. Periksa permission volume pada 9.7.

### 9.4.7 Trusted proxy dan konfigurasi aplikasi

Review `src/bootstrap/app.php`. Tambahkan pada closure `withMiddleware` yang sudah ada (jangan menimpa middleware existing):

``` php
$middleware->trustProxies(at: '*', headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO);
```

Ini pilihan terbatas pada proto karena hanya host proxy tepercaya boleh mengakses port loopback, dan host proxy overwrite proto. Jangan trust semua forwarded headers tanpa kontrol sumber. Untuk IP asli/rate limit, konfigurasi host Nginx real_ip dengan daftar CIDR Cloudflare resmi yang diperbarui, lalu teruskan X-Forwarded-For yang sudah disanitasi; gunakan trusted proxy CIDR internal yang terverifikasi dan uji spoofing sebelum memperluas header trust. Tanpa itu IP client bisa tercatat sebagai proxy. Periksa `retry_after` Redis queue \> 90 detik (mis. 120), timezone scheduler, secure cookie, URL generation dan default filesystem disk. Jangan jalankan queue jika config belum sesuai.

``` bash
sudo docker compose -f compose.prod.yaml config --quiet
git status --short
```

Jangan print `docker compose config` tanpa --quiet karena berisi secret. Simpan file konfigurasi non-secret ke Git setelah review, idealnya commit dari Mac dan pull ke VPS; jangan push env. Pastikan perubahan VPS tidak tertimpa pull.

## 9.5 --- Build dan install

Di VPS:

``` bash
cd /opt/selyno/platform
sudo docker compose -f compose.prod.yaml build app
sudo docker compose -f compose.prod.yaml build nginx
sudo docker compose -f compose.prod.yaml up -d --wait mysql redis
sudo docker compose -f compose.prod.yaml ps
sudo docker compose -f compose.prod.yaml run --rm --no-deps app php -v
sudo docker compose -f compose.prod.yaml run --rm --no-deps app composer check-platform-reqs --no-dev
```

Build gagal: cek composer scripts, PHP extension, memory (`free -h`, `sudo journalctl -k -n 50`), jangan pakai ignore-platform-reqs. Jika Composer membutuhkan key saat build, jangan masukkan key ke image; pindahkan script yang butuh runtime ke tahap setelah build. Jangan start app/queue/scheduler dulu. Periksa image build tidak mengandung env atau secret. Untuk update berikutnya gunakan tag commit unik, bukan menimpa tag rollback.

## 9.6 --- Database migration (pilihan: data existing)

### MacBook: export logical

Hentikan aktivitas tulis CMS dan worker/scheduler lokal selama snapshot jika perlu konsistensi media. Jangan start MySQL Docker lokal. Gunakan user MySQL lokal yang memiliki hak dump; ganti LOCAL_USER.

``` bash
mkdir -p ~/selyno-deploy-private
chmod 700 ~/selyno-deploy-private
umask 077
mysqldump -h 127.0.0.1 -P 3306 -u LOCAL_USER -p \
  --single-transaction --quick --no-tablespaces --set-gtid-purged=OFF \
  --column-statistics=0 --hex-blob --routines --triggers --events \
  db_selyno > ~/selyno-deploy-private/db_selyno.sql
```

Jika command gagal, jangan gunakan file parsial. Periksa size dan exit status. Review definers, collation, routines, events dan syntax 9.6 yang mungkin tidak kompatibel dengan 8.4. Jangan lakukan replace SQL global tanpa analisis. Snapshot logical downgrade bukan jaminan kompatibilitas. Jika export tool versi lokal tidak mendukung opsi, cek `mysqldump --help` dan sesuaikan. Simpan jumlah record tabel penting (users, products, pages, leads, migrations) untuk perbandingan. Transfer aman:

``` bash
scp ~/selyno-deploy-private/db_selyno.sql selyno-prod:/opt/selyno/backups/db_selyno.sql
```

### VPS: uji import ke database terpisah

``` bash
cd /opt/selyno/platform
chmod 600 /opt/selyno/backups/db_selyno.sql
sudo docker compose -f compose.prod.yaml exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -e "CREATE DATABASE selyno_import_test CHARACTER SET utf8mb4"'
sudo docker compose -f compose.prod.yaml exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot selyno_import_test' < /opt/selyno/backups/db_selyno.sql
```

Gate: tidak boleh ada error. Pastikan dump tidak mengandung USE db_selyno atau CREATE DATABASE yang mengalihkan target; review sebelum import. Bila gagal, pertahankan data asli, analisis error dan ulang pada database uji baru. Jangan gunakan --force. Jika tidak bisa kompatibel, pertimbangkan MySQL versi sumber yang masih didukung atau migrasi schema Laravel + transfer data terkontrol; jangan downgrade physical data.

### VPS: import target kosong

``` bash
sudo docker compose -f compose.prod.yaml exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -e "SHOW TABLES FROM db_selyno"'
```

Hanya jika target kosong dan test import sukses:

``` bash
sudo docker compose -f compose.prod.yaml exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot db_selyno' < /opt/selyno/backups/db_selyno.sql
sudo docker compose -f compose.prod.yaml run --rm app php artisan migrate:status
sudo docker compose -f compose.prod.yaml run --rm app php artisan migrate --force
```

Bandingkan jumlah record, schema dan 17 migration existing. Jangan jalankan seeder ulang untuk DB existing; RBAC seeder bisa mengubah role. Audit pending email_deliveries, follow-up, IndexNow dan jobs sebelum worker aktif. Redis lokal tidak ikut dipindahkan. Jangan replay email lama tanpa persetujuan. Database uji boleh dibersihkan setelah verifikasi dengan nama tepat dan konfirmasi. Jika memilih database fresh, skip import, jalankan migrate --force, review isi CatalogSeeder/RbacSeeder dan jalankan hanya seeder yang diperlukan.

## 9.7 --- Storage dan permission

Mac: periksa `du -sh src/storage/app/*` dan `ls -la src/public/storage`. Transfer hanya file persisten yang diperlukan (public uploads dan private files yang sah), bukan logs/cache/session. Contoh jika storage/app berisi data:

``` bash
cd ~/Sites/selyno
tar -czf ~/selyno-deploy-private/storage-app.tar.gz -C src/storage app
scp ~/selyno-deploy-private/storage-app.tar.gz selyno-prod:/opt/selyno/backups/
```

VPS: review archive (`tar -tzf ...`), pastikan tidak ada symlink/path berbahaya atau key tak diperlukan. Restore melalui container sementara root, bukan chmod 777:

``` bash
cd /opt/selyno/platform
sudo docker compose -f compose.prod.yaml run --rm --no-deps --user root -v /opt/selyno/backups:/restore:ro app sh -c 'tar -xzf /restore/storage-app.tar.gz -C storage && chown -R www-data:www-data storage'
```

Jika tidak ada archive, skip restore. Pastikan direktori runtime tersedia:

``` bash
sudo docker compose -f compose.prod.yaml run --rm --no-deps --user root app sh -c 'mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs && chown -R www-data:www-data storage && chmod -R u+rwX,go-rwx storage/app/private && chmod -R u+rwX,go+rX storage/app/public'
sudo docker compose -f compose.prod.yaml run --rm app sh -c 'test -w storage/framework/views && test -w storage/logs && test -w bootstrap/cache && ls -ld public/storage'
```

Nginx perlu read/traverse public upload, tidak boleh expose private. Periksa permission parent storage/app dan storage. File publik yang ternyata sensitif jangan dipublikasikan. Jika symlink public/storage salah, perbaiki di Dockerfile dan rebuild kedua image. Jalankan app dan web:

``` bash
sudo docker compose -f compose.prod.yaml up -d app nginx
sudo docker compose -f compose.prod.yaml exec nginx nginx -t
curl -fsS http://127.0.0.1:8080/up
```

## 9.8 --- Administrator

``` bash
sudo docker compose -f compose.prod.yaml exec app php artisan list | grep selyno
```

Jika command tersedia, gunakan `sudo docker compose -f compose.prod.yaml exec app php artisan selyno:admin` untuk admin production jika dibutuhkan. Untuk DB existing, cek admin dan role, reset password dengan mekanisme aplikasi yang tersedia, jangan buat duplikat. Uji login/forgot/logout, akses role editor/sales, larang akses admin untuk user biasa. Uji native `/admin/login` agar tidak bypass Turnstile/rate limit. Jangan gunakan password default. Untuk akses privat sebelum cutover, Mac: `ssh -N -L 8080:127.0.0.1:8080 selyno-prod` (pilih port lokal lain jika konflik); secure cookies/APP_URL production dapat membuat login HTTP tunnel tidak bekerja, lakukan UAT HTTPS pada cutover terkontrol.

## 9.9 --- Redis, Queue, Scheduler

``` bash
sudo docker compose -f compose.prod.yaml exec redis redis-cli ping
sudo docker compose -f compose.prod.yaml exec app php artisan schedule:list
sudo docker compose -f compose.prod.yaml exec app php artisan queue:failed
```

Review jadwal dan data pending, pastikan automation/indexing off. Setelah aman:

``` bash
sudo docker compose -f compose.prod.yaml up -d queue scheduler
sudo docker compose -f compose.prod.yaml ps
sudo docker compose -f compose.prod.yaml logs --tail=50 queue scheduler
sudo docker stats --no-stream
```

Jika tersedia, `php artisan selyno:health` dan `selyno:heartbeat` melalui exec app; cek `/health/ready`. Tunggu minimal satu interval heartbeat dan verifikasi scheduler/queue. Jangan retry semua failed jobs tanpa review. Periksa RAM, OOM, swap, Redis memory dan retry_after. Sesuaikan FPM children/memory limit berdasarkan hasil, bukan asumsi.

## 9.10 --- Brevo SMTP

Domain/sender dan SMTP sudah diuji sebelumnya, Laravel belum. Gunakan SMTP credential akun admin@selyno.com yang aktif, bukan key lama. Edit env runtime (atau .env jika belum dipisah):

``` dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=REPLACE_SMTP_LOGIN
MAIL_PASSWORD=REPLACE_SMTP_KEY
MAIL_FROM_ADDRESS=hello@selyno.com
MAIL_FROM_NAME="SELYNO Labs"
```

Review config/mail.php agar variable sesuai; port 587 STARTTLS, jangan pakai smtps. Jika supported, require TLS. Recreate runtime setelah perubahan env:

``` bash
sudo docker compose -f compose.prod.yaml up -d --force-recreate app queue scheduler
sudo docker compose -f compose.prod.yaml exec app php artisan tinker --execute="\Illuminate\Support\Facades\Mail::raw('SELYNO production SMTP test', function (\$m) { \$m->to('REPLACE_TEST_EMAIL')->subject('SMTP test'); });"
```

Jika Tinker tidak tersedia pada no-dev, gunakan forgot password untuk akun test atau command mail yang tersedia. Cek inbox, Brevo Delivered, SPF/DKIM/DMARC. Automation tetap false sampai disetujui. Jangan log credential.

## 9.11 --- Host Nginx cutover

Sebelum cutover backup config host dan pastikan TLS existing dipertahankan:

``` bash
sudo cp -a /etc/nginx/sites-available/selyno.com /etc/nginx/sites-available/selyno.com.pre-app
sudo nginx -t
sudo nano /etc/nginx/sites-available/selyno.com
```

Pada server block HTTPS yang sudah ada, ganti location / Coming Soon dengan:

``` nginx
location / {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Host $host;
    proxy_set_header X-Forwarded-Proto $scheme;
    proxy_set_header X-Forwarded-For $remote_addr;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-Host $host;
    proxy_set_header X-Forwarded-Port 443;
    proxy_read_timeout 90s;
    client_max_body_size 24m;
}
```

Pertahankan certificate, port 80 redirect, deny hidden files dan header noindex sementara. Review location regex existing agar tidak menghalangi Livewire/asset. Jangan duplikasi security headers yang konflik. Canonical www redirect dapat ditambahkan setelah UAT (sertifikat tetap mencakup www). Uji:

``` bash
sudo nginx -t && sudo systemctl reload nginx
curl -I https://selyno.com
curl -fsS https://selyno.com/up
```

Jika gagal, rollback host segera:

``` bash
sudo cp -a /etc/nginx/sites-available/selyno.com.pre-app /etc/nginx/sites-available/selyno.com
sudo nginx -t && sudo systemctl reload nginx
```

## 9.12 --- Security checklist

-   [ ] Cloudflare Full (strict), HTTPS redirect, DNSSEC, TLS minimum 1.2.
-   [ ] Host Nginx hanya 80/443 public, SSH 22; Docker hanya 127.0.0.1:8080.
-   [ ] `sudo ss -tulpn`, `sudo ufw status`, `sudo docker compose -f compose.prod.yaml ps`.
-   [ ] APP_DEBUG=false; .env, private storage, arbitrary PHP tidak dapat diakses via HTTP.
-   [ ] Trusted proxy/real client IP dan rate limit diuji; Cloudflare CIDR dari sumber resmi, jangan trust arbitrary XFF.
-   [ ] Turnstile login/forgot/contact termasuk native Filament path; verify hostname/action dan fail closed. Gunakan key production, jangan publish secret.
-   [ ] CSP report-only review browser console, sesuaikan analytics/Livewire; enforce hanya setelah UAT.
-   [ ] Review public repository, secret history, `composer audit --no-dev` dan image vulnerabilities; rotasi secret jika bocor.
-   [ ] Session secure/HttpOnly, CSRF, admin role, upload MIME/size, permission non-root PHP.
-   [ ] Cloudflare cache tidak menyimpan admin/auth/contact HTML. HSTS dan origin restriction setelah HTTPS/renewal diuji; jangan lock out SSH atau ACME.
-   [ ] `sudo certbot renew --dry-run` setelah perubahan proxy.

## 9.13 --- SEO dan analytics

Tetap noindex selama UAT. Review WebsiteConfig CMS: APP_URL, canonical/hreflang EN/ID, metadata, sitemap, robots, privacy/terms published, social links, product featured, about/contact. Configure GA4/GTM/Clarity hanya jika diperlukan; jangan double tracking; consent sebelum nonessential scripts. Review Bing Webmaster/IndexNow key dan initial submission setelah launch. Jangan aktifkan indexing sebelum halaman legal dan konten siap. Pastikan header X-Robots-Tag dari Coming Soon dihapus saat launch, bukan sekarang.

## 9.14 --- Production UAT

-   [ ] Homepage desktop/mobile, dark/light/system, EN/ID, logo/header/footer.
-   [ ] Products/detail/demo/blog/about/privacy/terms, 404 benar, tidak ada missing asset/Vite manifest.
-   [ ] Admin login/logout/reset password, RBAC, CRUD product/page/media, upload/download.
-   [ ] Contact lead test, CRM, BI, email test, no unwanted outbound email.
-   [ ] Queue/scheduler heartbeat, failed jobs, Redis, database row count.
-   [ ] HTTPS URL generation, Livewire request, cookies, redirect www, CSRF.
-   [ ] `curl -I https://selyno.com`, `/up`, `/health/ready` (jika tersedia), browser console.
-   [ ] `sudo docker stats --no-stream`, `free -h`, `df -h /`, logs, OOM/restart check.
-   [ ] Manual backup dan restore test berhasil.

Command diagnostic (jangan share log berisi PII/secret):

``` bash
sudo docker compose -f compose.prod.yaml ps
sudo docker compose -f compose.prod.yaml logs --tail=100 app nginx queue scheduler
sudo tail -n 50 /var/log/nginx/selyno-error.log
sudo docker compose -f compose.prod.yaml exec app php artisan migrate:status
sudo docker compose -f compose.prod.yaml exec app php artisan route:list
```

502: cek FPM dan Docker Nginx upstream; 500: logs/config/permission/key; 419: session/HTTPS/CSRF; missing manifest: build Vite; 413: host/container/PHP upload limits; DB access denied: cek env dan user existing (mengubah MYSQL_PASSWORD env tidak mengubah user volume lama); queue stuck: Redis memory, failed jobs, retry_after, worker logs. Jangan hapus volume untuk memperbaiki password.

## 9.15 --- Finalisasi deployment

-   [ ] Catat commit, image ID/digest, DB version, waktu deploy, hasil UAT dan rollback point.
-   [ ] Review dan commit konfigurasi non-secret, simpan env secara aman di luar Git.
-   [ ] Jangan menjalankan config:cache pada container sementara karena tidak persisten. Jika diperlukan, jalankan pada setiap runtime container melalui startup yang tervalidasi; cache dibangun dengan env production, bukan saat build. Untuk awal boleh tanpa cache.
-   [ ] Simpan backup manual DB dan storage terenkripsi/offsite, hapus dump sementara setelah backup terverifikasi dan sesuai retention.
-   [ ] Official launch hanya setelah backup otomatis, monitoring, security gate, SEO gate selesai.

### Backup manual sebelum update/cutover (VPS)

``` bash
cd /opt/selyno/platform
umask 077
B=/opt/selyno/backups/$(date +%Y%m%d-%H%M%S)
mkdir -m 700 "$B"
sudo docker compose -f compose.prod.yaml exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqldump -uroot --single-transaction --quick --no-tablespaces --set-gtid-purged=OFF --routines --triggers --events db_selyno' > "$B/db.sql"
# lanjut hanya jika dump sukses
sudo docker compose -f compose.prod.yaml exec -T app tar -czf - -C /var/www/html/storage app > "$B/storage.tar.gz"
git rev-parse HEAD > "$B/commit.txt"
sha256sum "$B/db.sql" "$B/storage.tar.gz" > "$B/SHA256SUMS"
```

Untuk konsistensi DB/media, hentikan writes/queue/scheduler pada maintenance window. Backup APP_KEY dan env secara terenkripsi terpisah. Restore test pada database dan volume terisolasi, bukan production. File dump berisi data pribadi; permission 600, jangan upload ke repo.

### Update berikutnya dan rollback

Review `git fetch origin`, `git log HEAD..origin/main --oneline`, backup, maintenance window, stop queue/scheduler, tag image lama dengan commit lama, `git pull --ff-only`, build image baru, migration terkontrol, recreate app/nginx, UAT, start worker. Jangan pull jika local changes belum disimpan. Gunakan tag immutable untuk release berikutnya. Rollback aplikasi menggunakan image lama yang disimpan, bukan build ulang dari tag mutable. Jika migration tidak backward-compatible, rollback perlu restore DB/storage dari snapshot dan dapat kehilangan writes setelah snapshot; konfirmasi sebelum restore. Untuk outage cepat, restore Coming Soon via 9.11. Jangan hapus volume atau image rollback.

## Pending sebelum v3.0 Official Launch

-   [ ] v2.5.7 Automated Backup: dump MySQL, media/env backup terenkripsi, Restic/Rclone offsite, timer, retention, restore drill, notifikasi. Target awal RPO 24 jam/RTO 2 jam belum teruji.
-   [ ] v2.5.8 Server Monitoring: Uptime Kuma, external uptime, resource/disk/SSL/queue/Redis alerts; dashboard private; cek direktori existing sebelum install. Jangan expose port monitoring publik.
-   [ ] Private GitHub repo + read-only deploy key (rekomendasi, belum diputuskan).
-   [ ] CI/CD, image pinning dan vulnerability scanning, real-IP hardening, full security review.
-   [ ] Launch: enable indexing dan automation secara terpisah setelah approval; monitor error dan leads.

## Batasan panduan

Disusun dari output terminal yang diberikan, bukan inspeksi repository lengkap. File config production di atas adalah rancangan yang harus dibuat/review, belum diterapkan atau diuji. Nama custom env, Composer hooks, Vite aktif, APP_KEY, media, data pending, kompatibilitas MySQL 9.6→8.4 dan runtime harus diverifikasi pada gate terkait. Jangan menganggap checklist selesai hanya karena command tersedia. Jika hasil berbeda, berhenti pada step tersebut dan analisis sebelum melanjutkan.
