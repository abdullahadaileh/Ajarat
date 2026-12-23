FROM node:22-bookworm-slim AS assets
WORKDIR /site
COPY . .
RUN npm ci --no-audit --no-fund && npm run build

FROM php:8.4-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends unzip libpq-dev && docker-php-ext-install pdo_pgsql && rm -rf /var/lib/apt/lists/*  && a2enmod rewrite headers  && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf  && printf '%s\n' '<Directory /var/www/html/public>' 'AllowOverride All' 'Options -Indexes' 'SetEnv HTTPS on' 'Header always set X-Robots-Tag "noindex, nofollow"' '</Directory>' '<Directory /var/www/html/storage>' 'AllowOverride None' 'Require all denied' '</Directory>' > /etc/apache2/conf-enabled/ajarat.conf
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr DB_CONNECTION=pgsql DB_SSLMODE=require SESSION_DRIVER=database SESSION_SECURE_COOKIE=true CACHE_STORE=database QUEUE_CONNECTION=sync MAIL_MAILER=array
COPY . .
COPY --from=assets /site/public/build ./public/build
RUN rm -rf .git .env && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache  && composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction  && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 80
CMD set -eu; : "${DB_URL:?Missing DB_URL}" "${APP_KEY:?Missing APP_KEY}"; export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("APP_KEY"),true));')"; export APP_URL="https://$RENDER_EXTERNAL_HOSTNAME"; su -s /bin/sh www-data -c 'php artisan migrate --force'; exec apache2-foreground
