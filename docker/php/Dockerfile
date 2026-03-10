# Partiamo dall'immagine base ufficiale
FROM php:8.2-fpm

# Installiamo le dipendenze di sistema e le estensioni PHP necessarie
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql gd bcmath

# Installiamo Composer (strumento fondamentale per PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Settiamo la cartella di lavoro
WORKDIR /var/www/html

# Esponiamo la porta per il PHP-FPM
EXPOSE 9000

# Permetto a PHP la scrittura nei log e nella cace
RUN chown -R www-data:www-data /var/www/html