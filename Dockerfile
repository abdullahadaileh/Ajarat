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
COPY <<'PHP' database/migrations/2026_12_23_000001_ajarat_hosting.php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address',45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
        Schema::create('hall_images', function (Blueprint $table) {
            $table->foreignId('hall_id')->primary()->constrained('halls')->cascadeOnDelete();
            $table->string('path')->unique();
            $table->string('mime');
            $table->longText('data');
        });
        if (!DB::table('pages')->where('slug','about')->exists()) {
            (new \Database\Seeders\PageSeeder)->run();
        }
    }
};
PHP
# Serve uploaded hall images from Postgres instead of the ephemeral disk.
COPY <<'PHP' /var/www/html/hosting-images.php
<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Hall;
Hall::saved(function (Hall $hall) {
    if (!$hall->wasChanged('image') && !$hall->wasRecentlyCreated) return;
    $path = $hall->image;
    if (!$path || !str_starts_with($path, 'halls/')) return;
    $disk = Storage::disk('public');
    $mime = $disk->mimeType($path);
    abort_unless(in_array($mime, ['image/jpeg','image/png','image/webp'], true), 422);
    DB::table('hall_images')->updateOrInsert(['hall_id' => $hall->getKey()], [
        'path' => $path, 'mime' => $mime, 'data' => base64_encode($disk->get($path))
    ]);
    $disk->delete($path);
});
Route::get('/storage/halls/{file}', function ($file) {
    $image = DB::table('hall_images')->where('path', 'halls/'.$file)->first();
    abort_unless($image, 404);
    return response(base64_decode($image->data), 200, ['Content-Type' => $image->mime, 'X-Content-Type-Options'=>'nosniff']);
})->where('file', '[a-zA-Z0-9._-]+');
PHP
RUN printf '\nrequire base_path("hosting-images.php");\n' >> routes/web.php
EXPOSE 80
CMD set -eu; : "${DB_URL:?Missing DB_URL}" "${APP_KEY:?Missing APP_KEY}"; export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("APP_KEY"),true));')"; export DB_URL="$(printf '%s' "$DB_URL" | sed 's/-pooler\././')"; export APP_URL="https://$RENDER_EXTERNAL_HOSTNAME"; su -s /bin/sh www-data -c 'php artisan migrate --force'; exec apache2-foreground
