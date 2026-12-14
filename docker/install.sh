#!/usr/bin/env bash
# Initial installation only. Existing volumes are never replaced.
set -euo pipefail
cd "$(dirname "$0")/.."
if [ "$#" -ne 1 ]; then echo 'Usage: ./docker/install.sh DOSSIER_SAUVEGARDE' >&2; exit 2; fi
backup_dir=$(cd "$1" && pwd)
for file in base.sql.gz media.tar.gz; do
  [ -f "$backup_dir/$file" ] || { echo "Archive absente : $file" >&2; exit 1; }
done
project=${COMPOSE_PROJECT_NAME:-iphes-collectiveaccess}
for vol in collectiveaccess-database collectiveaccess-media; do
  if docker volume inspect "${project}_${vol}" >/dev/null 2>&1; then
    echo "Installation existante détectée ($vol). Arrêt pour protéger les données." >&2; exit 1
  fi
done
if [ ! -f .env ]; then
  umask 077
  db_password=$(openssl rand -hex 24)
  root_password=$(openssl rand -hex 24)
  cat > .env <<ENV
CA_HTTP_PORT=8082
CA_PUBLIC_HTTP_PORT=8081
CA_DB_NAME=collectiveaccess
CA_DB_USER=collectiveaccess
CA_DB_PASSWORD=$db_password
CA_DB_ROOT_PASSWORD=$root_password
CA_ADMIN_EMAIL=mguillen@iphes.cat
ENV
fi
export COMPOSE_PROJECT_NAME=$project
printf 'Vérification des archives…\n'
gzip -t "$backup_dir/base.sql.gz" "$backup_dir/media.tar.gz"
docker compose build
docker compose up -d database
for attempt in $(seq 1 90); do
  if docker compose exec -T database sh -c 'mariadb-admin ping -h 127.0.0.1 -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" --silent' >/dev/null 2>&1; then break; fi
  sleep 2
done
docker compose exec -T database sh -c 'mariadb-admin ping -h 127.0.0.1 -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" --silent' >/dev/null
gzip -dc "$backup_dir/base.sql.gz" | docker compose exec -T database sh -c 'exec mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"'
gzip -dc "$backup_dir/media.tar.gz" | docker compose run --rm --no-deps -T --entrypoint tar providence -C /var/www/html -xf -
docker compose up -d
printf 'Installation terminée : http://localhost:8081/ et http://localhost:8082/\n'
