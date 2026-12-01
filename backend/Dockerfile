# Batik Binar — Laravel on Railway via Dockerfile.
# Alasan pakai Dockerfile (bukan Nixpacks): image resmi php:8.4-cli membangun
# pdo_mysql di atas mysqlnd, yang mendukung autentikasi caching_sha2_password
# milik MySQL 8.4 Railway. Build Nixpacks gagal di titik ini dengan
# SQLSTATE[HY000] [2054] karena driver MySQL PHP-nya tidak mengenali plugin itu.
FROM php:8.4-cli

ENV COMPOSER_ALLOW_SUPERUSER=1

# Ekstensi PHP yang dipakai Laravel + tool build.
RUN apt-get update && apt-get install -y \
        git unzip curl ca-certificates gnupg \
        libzip-dev libpng-dev libjpeg-dev libfreetype6-dev \
        libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd \
    && rm -rf /var/lib/apt/lists/*

# Composer (image resmi)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Node 20 (Vite 8 butuh Node >= 20)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY . .

# --ignore-platform-reqs: yajra/laravel-oci8 butuh ext-oci8 yang tidak dipasang
# (sama seperti build Nixpacks sebelumnya).
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs \
    && npm ci \
    && npm run build

EXPOSE 8080

# Migrate dulu; pakai ";" supaya kalau migrate gagal, server tetap jalan dan
# error-nya bisa dibaca di log (bukan crash-loop yang mematikan situs).
CMD ["sh", "-c", "php artisan migrate --force; php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
