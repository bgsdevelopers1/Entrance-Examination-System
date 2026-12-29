FROM php:8.2-apache

# Enable Apache modules required for .htaccess and security headers
RUN a2enmod rewrite headers

# Verify cURL extension is available (built into php:8.2-apache)
RUN php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'Missing curl extension\n'); exit(1); }"

# Allow .htaccess overrides inside DocumentRoot
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html/

RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod 755 /var/www/html/uploads

EXPOSE 80

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf; sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
