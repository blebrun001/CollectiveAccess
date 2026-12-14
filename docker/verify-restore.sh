#!/usr/bin/env bash
# Restore to disposable, isolated Docker resources; never touches active volumes.
set -euo pipefail
if [[ $# -ne 1 ]]; then echo "Usage: $0 DOSSIER_SAUVEGARDE" >&2; exit 2; fi
cd "$(dirname "$0")/.."
backup_dir=$1
[[ -f "$backup_dir/base.sql.gz" && -f "$backup_dir/media.tar.gz" ]] || { echo 'Archives introuvables.' >&2; exit 1; }
backup_dir=$(cd "$backup_dir" && pwd)
token=$(printf '%s-%s' "$$" "$RANDOM")
db_container="archiphes-restore-$token"
media_volume="archiphes-restore-$token"
cleanup() { docker rm -f "$db_container" >/dev/null 2>&1 || true; docker volume rm "$media_volume" >/dev/null 2>&1 || true; }
trap cleanup EXIT HUP INT TERM
docker volume create "$media_volume" >/dev/null
docker run -d --name "$db_container" --network none -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 -e MARIADB_DATABASE=archiphes_restore mariadb:10.11 >/dev/null
for ((attempt=0; attempt<60; attempt++)); do
  if docker exec "$db_container" mariadb -N -e "SHOW DATABASES LIKE 'archiphes_restore'" 2>/dev/null | grep -qx archiphes_restore; then break; fi
  sleep 1
done
docker exec "$db_container" mariadb -N -e "SHOW DATABASES LIKE 'archiphes_restore'" | grep -qx archiphes_restore
gzip -dc "$backup_dir/base.sql.gz" | docker exec -i "$db_container" mariadb archiphes_restore
gzip -dc "$backup_dir/media.tar.gz" | docker run --rm -i --network none -v "$media_volume:/restore" --entrypoint tar iphes-collectiveaccess-providence -C /restore -xf -
counts=$(docker exec "$db_container" mariadb -N archiphes_restore -e 'SELECT COUNT(*) FROM ca_objects WHERE deleted=0; SELECT COUNT(*) FROM ca_object_representations WHERE deleted=0;')
files=$(docker run --rm --network none -v "$media_volume:/restore:ro" --entrypoint sh iphes-collectiveaccess-providence -c 'find /restore/media -type f | wc -l')
printf 'Restauration isolée : notices puis médias enregistrés :\n%s\nFichiers restaurés : %s\n' "$counts" "$files"
