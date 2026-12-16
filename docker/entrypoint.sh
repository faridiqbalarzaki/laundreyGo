#!/bin/sh
set -e

PORT="${PORT:-8080}"

sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/__PORT__/${PORT}/g" /etc/apache2/sites-available/000-default.conf

if [ "${RUN_MIGRATION:-true}" = "true" ]; then
    attempt=1
    until php /var/www/html/database/migrate.php; do
        if [ "$attempt" -ge 10 ]; then
            echo "[entrypoint] Migrasi gagal setelah ${attempt} percobaan, server tetap dijalankan."
            break
        fi
        attempt=$((attempt + 1))
        echo "[entrypoint] Database belum siap, coba lagi dalam 3 detik..."
        sleep 3
    done
fi

exec apache2-foreground
