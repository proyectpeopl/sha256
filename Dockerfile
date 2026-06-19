# Usamos la imagen oficial de PHP con Apache incorporado
FROM php:8.2-apache

# Cambiamos el puerto por defecto de Apache (80) al 8080, que es el que prefiere Render
RUN sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

# Copiamos tu archivo PHP dentro del servidor web
COPY index.php /var/www/html/index.php

# Exponemos el puerto 8080
EXPOSE 8080