FROM php:8.2-apache

# Force IPv4 to fix QEMU network timeout
RUN echo 'Acquire::ForceIPv4 "true";' > /etc/apt/apt.conf.d/99force-ipv4

# Install dependency PHP yang dibutuhkan Mikhmon
RUN apt-get update && apt-get install -y \
    unzip \
    curl \
    && docker-php-ext-install mysqli \
    && rm -rf /var/lib/apt/lists/*

# Aktifkan mod rewrite (kadang dibutuhkan)
RUN a2enmod rewrite

# Set web root
WORKDIR /var/www/html

# Copy source Mikhmon
COPY mikhmonROS6/ /var/www/html/ros6/
COPY mikhmonROS7/ /var/www/html/ros7/
COPY index.php /var/www/html/index.php

# Permission
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80
