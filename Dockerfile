FROM php:8.2-apache

ENV PORT=8080

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html \
    && a2enmod rewrite

# Hacer que Apache escuche en 8080
RUN sed -i "s/Listen 80/Listen 8080/g" /etc/apache2/ports.conf \
    && sed -i "s/:80>/:8080>/g" /etc/apache2/sites-available/000-default.conf

EXPOSE 8080

CMD ["apache2-foreground"]
