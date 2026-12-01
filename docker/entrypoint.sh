#!/bin/sh
set -e

# writable runtime dirs live on /tmp (tmpfs when the root fs is read-only)
mkdir -p /tmp/apache2-run /tmp/apache2-lock

# product images: pristine copy from the image, uploads are added next to them
rm -rf /tmp/product_display
cp -r /opt/shoes/product_display /tmp/product_display

php /opt/shoes/seed.php init

exec "$@"
