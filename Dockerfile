# ==========================================
# Dockerfile - Application Laravel AgriGest
# ==========================================

# Image de base PHP FPM basée sur Debian/Alpine
FROM php:8.2-fpm

# Répertoire de travail dans le conteneur
WORKDIR /var/www

# Installation des dépendances système nécessaires aux extensions PHP et Laravel
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configuration et installation des extensions PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Copie de l'exécutable Composer depuis l'image officielle Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copie du code de l'application dans le répertoire de travail
COPY . /var/www

# Attribution des permissions appropriées aux répertoires de stockage et de cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Exposition du port 9000 pour FastCGI (Nginx)
EXPOSE 9000

# Commande par défaut pour démarrer PHP-FPM
CMD ["php-fpm"]
