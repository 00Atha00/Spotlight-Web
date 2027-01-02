FROM php:8.3-apache
RUN apt-get update && apt-get install -y libssl-dev unzip \
 && pecl install mongodb && docker-php-ext-enable mongodb
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/app
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader
COPY app ./app
COPY config ./config
COPY public ./public
COPY views ./views
# Agar admin bisa mengunggah foto
RUN chown -R www-data:www-data public/assets/img
# Hanya folder public yang bisa diakses dari browser
RUN sed -ri 's!/var/www/html!/var/www/app/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/app/public>\n Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf
# Render memberi nomor port lewat variabel PORT
CMD sh -c 'sed -i "s/Listen 80$/Listen ${PORT:-10000}/" /etc/apache2/ports.conf && sed -i "s/:80>/:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground'
