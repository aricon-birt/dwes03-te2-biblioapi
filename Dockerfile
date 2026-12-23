# =====================================================================
# Dockerfile - BiblioAPI (DWES03 TE2) para ejecutar en Docker y en Render
# ---------------------------------------------------------------------
# Imagen oficial de PHP con Apache incluido
FROM php:8.3-apache

# 1) Apache sirve solo src/public: el resto del código y el CSV
#    no son accesibles directamente desde el navegador.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/src/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && a2enmod rewrite

# 2) Reglas del Front Controller (todas las rutas van a index.php)
COPY docker/front-controller.conf /etc/apache2/conf-enabled/front-controller.conf

# 3) Copiamos el código. El usuario de Apache (www-data) tiene que poder
#    escribir en src/data para que POST, PUT y DELETE modifiquen el CSV.
WORKDIR /var/www/html
COPY src/ ./src/
RUN chown -R www-data:www-data src/data && chmod -R u+rwX src/data

# 4) Render indica el puerto en la variable PORT (por defecto 10000);
#    en local no existe y se usa el 80. Se ajusta Apache al arrancar.
EXPOSE 80
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
