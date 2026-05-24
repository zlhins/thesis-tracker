FROM php:8.2-cli

# 1. Instal sistem Linux dasar yang dibutuhkan untuk Laravel dan React
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libpq-dev zip unzip nodejs npm

# 2. Instal ekstensi PHP (Wajib untuk PostgreSQL / Supabase)
RUN docker-php-ext-install pdo_pgsql mbstring pcntl bcmath gd

# 3. Masukkan Composer untuk backend
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Pindahkan kodemu ke dalam server awan
WORKDIR /app
COPY . .

# 5. Instal semua library dan kompilasi React
RUN composer install --no-dev --optimize-autoloader
RUN npm install
RUN npm run build

# 6. Jalankan migrasi database dan nyalakan server aplikasinya
CMD php artisan migrate:force --seed && php -S 0.0.0.0:$PORT -t public