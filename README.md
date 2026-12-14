# ArchIPHES

ArchIPHES is a local catalogue for managing and exploring the IPHES photographic archive. It uses CollectiveAccess: **Providence** for records and images, and **Pawtucket** for browsing the catalogue.

## Installation on Windows

Install Git, Docker Desktop and WSL 2 with Ubuntu, then enable WSL integration in Docker Desktop. Download `base.sql.gz` and `media.tar.gz` from the shared Google Drive folder and place them in the same folder.

Start Docker Desktop, open the Ubuntu terminal and run:

```sh
git clone https://github.com/blebrun001/CollectiveAccess.git
cd CollectiveAccess
./docker/install.sh /path/to/backup-folder
```

Replace `/path/to/backup-folder` with the path to the folder containing the two downloaded files. The repository is private, so GitHub access is required. In WSL, Windows files are available under `/mnt/c/Users/...`. Allow space for the archives, extracted data and Docker. Providence login details will be shared separately. The script will not replace an existing installation.

## Starting and stopping

In the repository folder, with Docker Desktop running:

```sh
docker compose up -d  # start
docker compose stop   # stop without deleting data
```

- Manage records: http://localhost:8082/
- Browse the catalogue: http://localhost:8081/
- Test requests: http://localhost:8025/ — no emails are sent.

Records and images remain on your computer and are not included in Git. To back them up, close editing sessions, run `./docker/backup.sh` and keep the backup in a private location and on a separate device. Do not run `docker compose down --volumes`: this command deletes local data.
