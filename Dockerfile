FROM php:8.2-apache

ENV DEBIAN_FRONTEND=noninteractive

# Install core dependencies, Node.js, and libsodium
RUN apt-get update && apt-get install -y --no-install-recommends \
    zip unzip libpq-dev curl git build-essential \
    libz-dev libpng-dev libjpeg-dev libfreetype6-dev \
    libsodium-dev \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# I-install at i-enable ang sodium nang tama
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql pdo_pgsql pgsql bcmath gd sodium \
    && docker-php-ext-enable sodium

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html
COPY . .

# 👇 ITO ANG BINAGO NATIN: Nilagyan ng version at --no-update
RUN composer require symfony/mime:^7.4 --no-interaction --no-scripts --no-update

# Adjust Apache Document Root to /public
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/apache2.conf

# Vite Environment Variables
ARG VITE_PUSHER_APP_KEY
ARG VITE_PUSHER_APP_CLUSTER
ENV VITE_PUSHER_APP_KEY=$VITE_PUSHER_APP_KEY
ENV VITE_PUSHER_APP_CLUSTER=$VITE_PUSHER_APP_CLUSTER

# Final Install (remove the lock file to force fresh install)
RUN rm -f composer.lock
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
    && npm install --no-audit --prefer-offline \
    && npm run build

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expose the web port
EXPOSE 80

# Entrypoint script (migrate then start Apache)
RUN printf "#!/bin/bash\necho 'Running database migrations...'\nphp artisan migrate --force\necho 'Starting Apache...'\napache2-foreground" > /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

CMD ["/usr/local/bin/entrypoint.sh"]