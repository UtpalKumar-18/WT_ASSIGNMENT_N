FROM php:8.2-apache

WORKDIR /var/www/html

# Copy the application into Apache's document root.
COPY . /var/www/html/

# Use Render's PORT (10000 fallback) and bind Apache on all interfaces.
RUN printf '#!/bin/sh\nset -eu\nPORT="${PORT:-10000}"\nprintf "Listen %s\\n" "$PORT" > /etc/apache2/ports.conf\nsed -ri "s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf\nexec apache2-foreground\n' > /usr/local/bin/render-start \
    && chmod +x /usr/local/bin/render-start \
    && chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["/usr/local/bin/render-start"]
