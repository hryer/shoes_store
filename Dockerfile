FROM php:8.3-apache-bookworm

# Apache listens on 8080 only and keeps all runtime state under /tmp

RUN docker-php-ext-install mysqli \
 && a2enmod rewrite headers \
 && apt-get update \
 && apt-get install -y --no-install-recommends wget \
 && rm -rf /var/lib/apt/lists/* \
 && echo "# ports configured in sites" > /etc/apache2/ports.conf \
 && sed -i -e 's#/var/run/apache2\$SUFFIX#/tmp/apache2-run#' \
           -e 's#/var/lock/apache2\$SUFFIX#/tmp/apache2-lock#' /etc/apache2/envvars \
 && a2dissite 000-default \
 && a2disconf other-vhosts-access-log

COPY docker/apache-site.conf /etc/apache2/sites-available/shoes.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-shoes.ini
RUN a2ensite shoes

COPY docker/seed.php /opt/shoes/seed.php
COPY database/fr_shoesstoredb.sql /opt/shoes/seed.sql
COPY docker/entrypoint.sh /usr/local/bin/shoes-entrypoint
COPY docker/demo-reset /usr/local/bin/demo-reset

COPY --chown=root:root . /var/www/html
RUN set -e; cd /var/www/html \
 && mv asset/product_display /opt/shoes/product_display \
 && ln -s /tmp/product_display asset/product_display \
 && rm -rf docker database \
 && echo ok > healthz \
 && find /var/www/html -type d -exec chmod 755 {} + \
 && find /var/www/html -type f -exec chmod 644 {} + \
 && chmod -R a+rX /opt/shoes

ARG GIT_SHA=unknown
LABEL org.opencontainers.image.source="https://github.com/hryer/shoes_store" \
      org.opencontainers.image.revision="${GIT_SHA}"

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s \
  CMD wget -q --spider http://127.0.0.1:8080/healthz || exit 1

ENTRYPOINT ["shoes-entrypoint"]
CMD ["apache2-foreground"]
