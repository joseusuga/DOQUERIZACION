FROM php:8.2-apache

# Composer como root sin warning
ENV COMPOSER_ALLOW_SUPERUSER=1

# Paquetes del sistema necesarios + extensiones PHP
# - libzip-dev + unzip: para composer (descargas .zip)
# - git: composer puede necesitarlo para bajar desde source
# - pdo_mysql: driver MySQL
# - zip: extensión PHP zip
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      libzip-dev unzip git \
 && docker-php-ext-install pdo pdo_mysql \
 && docker-php-ext-configure zip \
 && docker-php-ext-install zip \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiamos solo composer.json (y lock si lo tuvieras) para aprovechar cache
COPY composer.json ./
# Si tuvieras composer.lock, descomenta la siguiente línea:
# COPY composer.lock ./

# Intento de instalar deps en build (útil si NO montas el volumen).
# Si luego montas ./api como volumen en runtime, tendrás que correr "composer install" de nuevo dentro del contenedor (ver pasos).
RUN composer install --no-dev --no-interaction --prefer-dist || true

# Copiamos el resto del proyecto
COPY . .

# Apuntamos DocumentRoot a /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Asegurar permisos de entrypoint
RUN chmod +x /var/www/html/entrypoint.sh

EXPOSE 80
CMD ["./entrypoint.sh"]
