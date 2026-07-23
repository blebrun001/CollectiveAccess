#!/bin/sh
set -eu

public_media_dir=/var/www/html/media/iphes_photo_public
providence_media_dir=/var/www/html/media/iphes_photo_test
ban_hammer_conf=/var/www/html/themes/archiphes/conf/ban_hammer.conf
ban_hammer_enabled=${CA_BAN_HAMMER_ENABLED:-0}

case "$ban_hammer_enabled" in
    0|1) ;;
    *)
        echo "CA_BAN_HAMMER_ENABLED must be 0 or 1" >&2
        exit 1
        ;;
esac

# All host requests share Docker's gateway IP in this local-only stack. An IP
# ban caused by a command-line client would otherwise also block web browsers.
sed -i "s/^enabled[[:space:]]*=.*/enabled = $ban_hammer_enabled/" "$ban_hammer_conf"

mkdir -p /var/www/html/app/tmp/iphes_photo_publicCache
chown -R www-data:www-data /var/www/html/app/tmp

if [ ! -e "$public_media_dir" ]; then
    ln -s "$providence_media_dir" "$public_media_dir"
fi

exec apache2-foreground
