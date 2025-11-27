FROM php:8.2-apache

# Instalar dependencias de SQLite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

COPY public/ /var/www/html/
COPY db.php /var/www/db.php

EXPOSE 80
