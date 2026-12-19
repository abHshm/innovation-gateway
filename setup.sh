#!/usr/bin/env bash
# Run from the root of a FRESH Laravel 11/12 project:
#   bash setup.sh
set -e
echo "==> Copying Innovation Gateway files..."
SRC="$(cd "$(dirname "$0")" && pwd)"
for d in app bootstrap database lang resources routes; do
  cp -R "$SRC/$d" ./
done

if [ ! -f .env ]; then cp .env.example .env && php artisan key:generate; fi

echo "==> Setting locale in .env..."
sed -i.bak 's/^APP_LOCALE=.*/APP_LOCALE=ar/; s/^APP_FALLBACK_LOCALE=.*/APP_FALLBACK_LOCALE=en/' .env && rm -f .env.bak

echo "==> Now set your MySQL credentials in .env (DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, DB_PASSWORD)."
read -p "Press Enter when the database is ready... " _

php artisan migrate --seed
php artisan config:clear
echo "==> Done. Start the server with: php artisan serve"
echo "    admin@innovation.test / reviewer@innovation.test / innovator@innovation.test  — password: password"
