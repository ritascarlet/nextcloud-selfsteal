# Nextcloud Login Page
FROM php:8.1-apache

RUN a2enmod rewrite

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

RUN mkdir -p /var/lib/php/sessions \
    && chown -R www-data:www-data /var/lib/php/sessions \
    && chmod -R 777 /var/lib/php/sessions

EXPOSE 80

CMD ["apache2-foreground"]
