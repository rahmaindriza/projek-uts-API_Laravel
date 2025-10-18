FROM php:8.2-apache
COPY src/ /var/www/html/
#enable useful apache modules
RUN a2enmod rewrite 
RUN docker-php-ext-install pdo pdo_mysql mysqli && docker-php-ext-enable pdo_mysql mysqli

WORKDIR /the/www/html