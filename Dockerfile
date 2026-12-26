FROM php:8.4-apache
WORKDIR /var/www/html
COPY index.php submit.php ./
COPY includes/ includes/
COPY css/ css/
COPY js/ js/
COPY assets/ assets/
RUN chmod -R a=rX /var/www/html
ENV PORT=10000
EXPOSE 10000
CMD ["sh","-c","sed -i \"s/^Listen 80$/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT}>/\" /etc/apache2/sites-enabled/000-default.conf && exec apache2-foreground"]
