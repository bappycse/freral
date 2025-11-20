FROM sail-8.2/app

# Install PHP Redis extension
RUN apt-get update \
    && pecl install redis \
    && docker-php-ext-enable redis
