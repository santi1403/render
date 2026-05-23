# 1. Usamos una imagen oficial de PHP con el servidor web Apache integrado
FROM php:8.2-apache

# 2. Copiamos todos los archivos de nuestra carpeta local dentro del servidor
COPY . /var/www/html/

# 3. Exponemos el puerto 80, que es el estándar para el tráfico web HTTP
EXPOSE 80