FROM php:8.2-fpm-alpine

# Install SQLite dependency + extensions
RUN apk add --no-cache sqlite sqlite-dev \
    && docker-php-ext-install pdo_sqlite \
    && docker-php-ext-enable pdo_sqlite

# Set working directory
WORKDIR /var/www/html

# Copy only needed files
COPY ./addToCart.php ./cart.php ./details.php ./index.php ./login.php ./logout.php ./setup.php ./updateCart.php ./
COPY classes ./classes
COPY db ./db
COPY images ./images

# Set correct permissions for SQLite DB folder
RUN chown -R www-data:www-data /var/www/html/db \
    && chmod -R 750 /var/www/html/db

# Run as non-root user (www-data already exists in Alpine PHP)
USER www-data

EXPOSE 9000
CMD ["php-fpm"]
