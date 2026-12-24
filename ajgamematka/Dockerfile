FROM php:8.2-apache

# Install system dependencies and PHP extensions (mysqli, pdo_mysql, gd)
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install mysqli pdo pdo_mysql gd \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Enable .htaccess overrides for CodeIgniter routing
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html

# Remove legacy cPanel/aaPanel .user.ini (open_basedir) and log PHP errors to Render stderr
RUN rm -f /var/www/html/.user.ini \
    && printf "log_errors = On\nerror_log = /dev/stderr\nerror_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE\n" > /usr/local/etc/php/conf.d/render.ini \
    && mkdir -p /var/www/html/uploads /var/www/html/captcha_images /var/www/html/system/application/logs \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/captcha_images /var/www/html/system/application/logs \
    && chmod -R 775 /var/www/html/uploads /var/www/html/captcha_images /var/www/html/system/application/logs

# Render sets $PORT dynamically (default 10000)
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf; sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
