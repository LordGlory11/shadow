# 1. Usar una imagen base de PHP con Apache (recomendado para PHP)
FROM php:8.3-apache

# 2. Instalar extensiones necesarias (ej. MySQL, cURL, etc.)
# Reemplaza 'pdo_mysql' con las extensiones que uses
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        libzip-dev \
        libonig-dev && \
    docker-php-ext-install pdo pdo_mysql opcache mbstring zip

# 3. Instalar Composer (el gestor de dependencias de PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Copiar el código de la API al directorio raíz de Apache
COPY . /var/www/html

# 5. Ejecutar la instalación de dependencias de Composer (si usas frameworks como Laravel, Symfony, etc.)
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader

# 6. Configurar permisos (especialmente si usas un framework que escribe logs)
RUN chown -R www-data:www-data /var/www/html/storage || true # Ejemplo de permisos para Laravel

# Exponer el puerto 80 (puerto por defecto de Apache en Docker)
EXPOSE 80