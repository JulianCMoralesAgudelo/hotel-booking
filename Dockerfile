FROM php:8.1-fpm

# --- Instalación de dependencias del sistema ---
RUN apt-get update && apt-get install -y \
    nginx \
    zip unzip git curl \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    supervisor \
 && docker-php-ext-configure gd --with-jpeg --with-freetype \
 && docker-php-ext-install pdo pdo_mysql mbstring zip gd \
 && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# --- Directorio de trabajo ---
WORKDIR /var/www/html

# --- Copia completa del proyecto ---
COPY . /var/www/html

# --- Nginx config y Supervisor ---
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# --- Permisos SIMPLIFICADOS y seguros ---
RUN chown -R www-data:www-data /var/www/html \
 && chmod -R 755 /var/www/html

# --- Variables de entorno ---
ENV APP_ENV=production \
    APP_DEBUG=false

# --- Exponer puerto ---
EXPOSE 80

# --- Iniciar servicios ---
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]