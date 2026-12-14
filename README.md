# ArchIPHES

Catalogue photographique local : Providence (gestion) et Pawtucket (consultation).

## Installation sur Windows

Installer Git, Docker Desktop et WSL 2 avec Ubuntu ; activer l’intégration WSL dans Docker Desktop. Démarrer Docker Desktop. Dans le terminal Ubuntu :

```sh
git clone https://github.com/blebrun001/CollectiveAccess.git
cd CollectiveAccess
./docker/install.sh /chemin/vers/la-sauvegarde
```

Le dépôt est privé : un accès GitHub est nécessaire. Le dossier de sauvegarde transmis séparément doit contenir `base.sql.gz` et `media.tar.gz`. Sous WSL, les fichiers Windows sont accessibles dans `/mnt/c/Users/...`. Prévoir de l’espace libre pour le téléchargement, les données décompressées et Docker. L’installation crée des mots de passe locaux dans `.env` ; les identifiants Providence sont transmis séparément. Le script refuse de remplacer une installation existante.

## Utilisation

Depuis le dossier du dépôt, Docker Desktop ouvert :

```sh
docker compose up -d       # démarrer
docker compose stop        # arrêter sans effacer les données
```

- Catalogue : http://localhost:8081/ ; gestion : http://localhost:8082/.
- Dans une notice Providence, régler **Accès à l’image** et **Vérification de la notice**. Les images existantes sont initialisées en HD libre et les notices « À vérifier ».
- Les demandes sont interceptées localement : aucun courriel n’est envoyé. Interface de test : http://localhost:8025/.
- Les notices et images sont stockées localement, pas dans Git. Une pull request transmet les modifications du code, pas celles du catalogue.

## Sauvegarde

Fermer les sessions de saisie, puis exécuter `./docker/backup.sh`. Conserver la sauvegarde dans un espace privé et sur un autre support ; elle contient des données et des identifiants. Ne pas utiliser `docker compose down --volumes` : cette commande efface le catalogue local.
