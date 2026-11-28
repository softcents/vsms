# VSMS — সার্ভার সেটআপ গাইড (aaPanel)

এই ডকুমেন্টটা `vsms.softcents.com`-এ এখন যা চলছে, সেটার হুবহু নকল করে লেখা।
নতুন সার্ভারে একই সেটআপ করতে এই ধাপগুলো অনুসরণ করুন।

---

## ১. এখন যা ইনস্টল করা আছে

| উপাদান | ভার্সন | কাজ |
| --- | --- | --- |
| OS | Debian 12 (bookworm) | সার্ভার |
| aaPanel | প্যানেল পোর্ট **7788** | সাইট, SSL, DB, ক্রন |
| Nginx | 1.30.8 | ওয়েব সার্ভার |
| PHP | **8.4.25** (FPM + CLI) | অ্যাপ (Laravel 13 দরকার) |
| PostgreSQL | **18** | মূল ডাটাবেস (`vsms_softcents`) |
| Redis | 7.2.17 | session + cache |
| RabbitMQ | 3.12.4 | queue (queue:work rabbitmq) |
| Docker | 20.10.24 | FreeSWITCH কন্টেইনার |
| Node.js / npm | 26.13 / 11.20 | শুধু asset build-এর জন্য |

> **মনে রাখুন:** এই সার্ভারে MySQL/MariaDB নেই — সব ডাটা PostgreSQL-এ।

---

## ২. ফোল্ডার ও পাথ

```
কোড              /www/wwwroot/vsms.softcents.com
Web root          /www/wwwroot/vsms.softcents.com/public
Nginx vhost       /www/server/panel/vhost/nginx/vsms.softcents.com.conf
SSL সার্টিফিকেট    /www/server/panel/vhost/cert/vsms.softcents.com/
PHP 8.4           /www/server/php/84/bin/php
PostgreSQL        /www/server/pgsql/bin/psql
অ্যাপ লগ           storage/logs/laravel.log
Nginx লগ          /www/wwwlogs/vsms.softcents.com.log
Worker লগ         journalctl -u voicesms-worker -f
```

---

## ৩. নতুন সার্ভারে aaPanel বসানো

Debian 12 ফ্রেশ ইনস্টলে:

```bash
URL=https://www.aapanel.com/script/install_7.0_en.sh && curl -ksSO $URL && bash install_7.0_en.sh aapanel
```

তারপর প্যানেলে ঢুকে **App Store** থেকে এক এক করে ইনস্টল করুন:

- Nginx (1.30+)
- PHP **8.4** — নিচের এক্সটেনশনগুলো সহ:
  `bcmath, pcntl, posix, pdo, pdo_pgsql, pgsql, redis, intl, gd, zip, exif, fileinfo, soap, sockets, sodium, opcache, mbstring, curl`
- PostgreSQL **18**
- Redis
- RabbitMQ
- Docker
- Supervisor (ঐচ্ছিক — আমরা systemd ব্যবহার করি)

সবশেষে সিস্টেম প্যাকেজ:

```bash
apt update && apt -y install git unzip ffmpeg
```

> `ffmpeg`/`ffprobe` লাগবে — অডিও প্রসেসিং (`pbmedia/laravel-ffmpeg`) এর জন্য।

---

## ৪. ডোমেইন, সাইট আর SSL

aaPanel → **Website → Add site**

| ফিল্ড | মান |
| --- | --- |
| Domain | `vsms.softcents.com` |
| Root directory | `/www/wwwroot/vsms.softcents.com/public` |
| PHP version | **8.4** |
| Database | তৈরি করব পরের ধাপে |

সাইট যোগ হওয়ার পর **SSL → Let's Encrypt** দিয়ে সার্টিফিকেট নিন, আর
**Force HTTPS** চালু করুন।

vhost-এ যেগুলো থাকতেই হবে (aaPanel ডিফল্টে কিছু থাকে, বাকিটা যোগ করুন):

```nginx
root /www/wwwroot/vsms.softcents.com/public;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    try_files $uri =404;
    include fastcgi.conf;
    fastcgi_pass unix:/tmp/php-cgi-84.sock;   # PHP 8.4 এর socket
    fastcgi_index index.php;
    fastcgi_read_timeout 300;
}

# .env, .git, README কখনো সার্ভ না
location ~ ^/(\.user.ini|\.htaccess|\.git|\.env|\.svn|README\.md) { deny all; }
```

---

## ৫. ডাটাবেস তৈরি

```bash
sudo -u postgres psql <<'SQL'
CREATE USER vsms_user WITH PASSWORD '<শক্ত-পাসওয়ার্ড>';
CREATE DATABASE vsms_softcents OWNER vsms_user;
GRANT ALL PRIVILEGES ON DATABASE vsms_softcents TO vsms_user;
SQL
```

---

## ৬. `.env` সেটআপ

রিপোতে `.env` নেই (ইচ্ছাকৃতভাবে)। `.env.example` কপি করে ভরে নিন:

```bash
cp .env.example .env
/www/server/php/84/bin/php artisan key:generate
```

যেগুলো অবশ্যই ঠিক করতে হবে:

```dotenv
APP_NAME="Voice SMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://vsms.softcents.com
APP_LOCALE=bn

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=vsms_softcents
DB_USERNAME=vsms_user
DB_PASSWORD=<শক্ত-পাসওয়ার্ড>

SESSION_DRIVER=redis
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

QUEUE_CONNECTION=rabbitmq
RABBITMQ_HOST=localhost
RABBITMQ_PORT=5672
RABBITMQ_USER=<rabbitmq user>
RABBITMQ_PASSWORD=<rabbitmq password>
RABBITMQ_VHOST=/
RABBITMQ_QUEUE=default

LOG_CHANNEL=stack
LOG_LEVEL=error

# অডিও / TTS / পেমেন্ট (নিজের কী বসান)
AZURE_TTS_KEY=
AZURE_TTS_REGION=
FROLAX_TTS_BASE_URL=
FROLAX_TTS_API_KEY=
PIPRAPAY_BASE_URL=
PIPRAPAY_API_KEY=

FFMPEG_BINARIES=/usr/bin/ffmpeg
FFPROBE_BINARIES=/usr/bin/ffprobe
```

> `.env` ফাইলের পারমিশন `640` আর মালিক `www:www` রাখুন। কখনো Git-এ কমিট করবেন না।

---

## ৭. কোড ডিপ্লয় (প্রথমবার)

```bash
cd /www/wwwroot
git clone git@github.com:softcents/vsms.git vsms.softcents.com
cd vsms.softcents.com

composer install --no-dev --optimize-autoloader
npm ci && npm run build

cp .env.example .env      # তারপর উপরের মানগুলো বসান
php artisan key:generate

php artisan migrate --force
php artisan storage:link

chown -R www:www storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache
chmod 640 .env && chown www:www .env

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**গুরুত্বপূর্ণ:** এখানে CLI-তে ডিফল্ট `php` 8.2, তাই সব কমান্ড
`/www/server/php/84/bin/php artisan ...` দিয়ে চালান, নইলে
"requires PHP >= 8.4" এরর আসবে।

---

## ৮. Queue Worker আর Scheduler (systemd)

`/etc/systemd/system/voicesms-worker.service`:

```ini
[Unit]
Description=VSMS RabbitMQ Worker
After=network.target rabbitmq-server.service

[Service]
Type=simple
User=www
WorkingDirectory=/www/wwwroot/vsms.softcents.com
ExecStart=/www/server/php/84/bin/php /www/wwwroot/vsms.softcents.com/artisan queue:work rabbitmq --queue=calling,default --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=5
TimeoutStopSec=10

[Install]
WantedBy=multi-user.target
```

`/etc/systemd/system/voicesms-schedule.service`:

```ini
[Unit]
Description=VSMS Scheduler
After=network.target

[Service]
Type=simple
User=www
WorkingDirectory=/www/wwwroot/vsms.softcents.com
ExecStart=/www/server/php/84/bin/php /www/wwwroot/vsms.softcents.com/artisan schedule:work
Restart=always
RestartSec=5
TimeoutStopSec=10

[Install]
WantedBy=multi-user.target
```

চালু করা:

```bash
systemctl daemon-reload
systemctl enable --now voicesms-worker voicesms-schedule
systemctl status voicesms-worker
```

---

## ৯. FreeSWITCH

এই সার্ভারে FreeSWITCH চলে Docker-এ, হোস্ট নেটওয়ার্কে:

```bash
docker run -d \
  --name voice-pro-freeswitch \
  --network host \
  --restart unless-stopped \
  voice-pro-freeswitch:migrated
```

> ইমেজটার নাম `voice-pro-freeswitch:migrated` — এটা এই সার্ভারে বানানো লোকাল ইমেজ।
> নতুন সার্ভারে যেতে হলে ইমেজটা `docker save` / `docker load` দিয়ে সরাসরি কপি করতে হবে,
> অথবা Dockerfile থেকে আবার বিল্ড করতে হবে।
>
> **সতর্কতা:** `--network host` মানে কন্টেইনার হোস্টের সব নেটওয়ার্ক দেখতে পায়।
> এর বদলে নির্দিষ্ট পোর্ট ম্যাপ (SIP `5060/udp`, RTP রেঞ্জ) ব্যবহার করা নিরাপদ।

CDR লেখা হয় কন্টেইনারের ভিতরে: `/var/log/freeswitch/cdr-csv/Master.csv`

ESL লিসেনার (অ্যাপের দিক থেকে) আলাদা সার্ভিসে চলে:

```bash
# /etc/systemd/system/voicesms-freeswitch.service
# ExecStart=/www/server/php/84/bin/php /www/wwwroot/vsms.softcents.com/artisan freeswitch:listen
systemctl enable --now voicesms-freeswitch
```

---

## ১০. ফায়ারওয়াল ও পোর্ট

```bash
ufw allow 22/tcp        # SSH
ufw allow 80/tcp        # HTTP
ufw allow 443/tcp       # HTTPS
ufw allow 7788/tcp      # aaPanel (ভালো হয় নিজের আইপিতে সীমিত রাখলে)

# FreeSWITCH (যেটুকু দরকার)
ufw allow 5060/udp
ufw allow 39000:40000/udp
```

**কখনোই** `5432` (PostgreSQL) বা `3306` (MySQL) পাবলিক ইন্টারনেটে খুলবেন না।
রিমোট রিড-অনলি দরকার হলে `pg_hba.conf`-এ শুধু নির্দিষ্ট আইপি দিন।

---

## ১১. সেটআপ ঠিক আছে কি না যাচাই

```bash
curl -o /dev/null -w '%{http_code}\n' https://vsms.softcents.com        # 200 হওয়া উচিত
/www/server/php/84/bin/php artisan about
/www/server/php/84/bin/php artisan migrate:status
systemctl is-active nginx php-fpm-84 voicesms-worker voicesms-schedule
docker ps --filter name=voice-pro-freeswitch
tail -f storage/logs/laravel.log
```

আর বাইরে থেকে এগুলো **৪০৪** হতে হবে:
`/.env`, `/.git/config`, `/storage/logs/laravel.log`, `/composer.json`

`/login` আর `/superadmin` খোলা উচিত, আর `public/storage` সিমলিংকটা
`../storage/app/public`-এ পয়েন্ট করা উচিত — না হলে আপলোড করা অডিও/ছবি সার্ভ হবে না।

---

## ১২. পরবর্তী আপডেট (রুটিন ডিপ্লয়)

```bash
cd /www/wwwroot/vsms.softcents.com
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
systemctl restart voicesms-worker voicesms-schedule voicesms-freeswitch
```

কোড বদলালে `storage/app` আর `.env` কখনো `git pull`-এ মুছবে না — ওগুলো ignore করা।

---

## ১৩. ব্যাকআপ

```bash
# ডাটাবেস
sudo -u postgres pg_dump vsms_softcents | gzip > /root/backup/vsms_$(date +%F).sql.gz

# কোড + আপলোড
tar czf /root/backup/site_$(date +%F).tar.gz \
  -C /www/wwwroot vsms.softcents.com --exclude=vendor --exclude=node_modules

# .env আলাদা রাখুন (কখনো পাবলিক রিপোতে নয়)
cp .env /root/backup/env_$(date +%F).bak
```

aaPanel → **Cron** দিয়ে এগুলো দৈনিক চালানো যায়।

> **বর্তমান সার্ভারে লক্ষ্য করুন:** `vsms.softcents.com`-এর কোনো স্বয়ংক্রিয় ব্যাকআপ
> এখনো চালু নেই (শুধু `sms.softcents.com`-এর আছে)। এটা চালু করা দরকার।
