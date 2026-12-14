#!/usr/bin/env bash
# Run from any directory. Pause catalogue edits while creating a consistent pair.
set -euo pipefail
umask 077
cd "$(dirname "$0")/.."
backup_root=../../90_Archives/Sauvegardes_techniques
mkdir -p "$backup_root"
backup_dir=$(mktemp -d "$backup_root/collectiveaccess.XXXXXX")
trap 'echo "Sauvegarde incomplète : $backup_dir" >&2' HUP INT TERM EXIT

docker compose exec -T database sh -c 'exec mariadb-dump --single-transaction --quick -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' | gzip > "$backup_dir/base.sql.gz"
docker compose exec -T providence tar -C /var/www/html -cf - media | gzip -1 > "$backup_dir/media.tar.gz"
cp .env "$backup_dir/env.local"
gzip -t "$backup_dir/base.sql.gz" "$backup_dir/media.tar.gz"
trap - HUP INT TERM EXIT
printf 'Sauvegarde créée : %s\n' "$backup_dir"
