# ArchIPHES

ArchIPHES est un catalogue local pour gérer et consulter l’archive photographique de l’IPHES. Il utilise CollectiveAccess : **Providence** pour les notices et les images, et **Pawtucket** pour la consultation.

## Installation sur Windows

Installer Git, Docker Desktop et WSL 2 avec Ubuntu, puis activer l’intégration WSL dans Docker Desktop. Télécharger les fichiers `base.sql.gz` et `media.tar.gz` depuis le dossier Drive partagé et les placer dans un même dossier.

Démarrer Docker Desktop, puis ouvrir le terminal Ubuntu et exécuter :

```sh
git clone https://github.com/blebrun001/CollectiveAccess.git
cd CollectiveAccess
./docker/install.sh /chemin/vers/le/dossier/de-sauvegarde
```

Le dépôt est privé : un accès GitHub est nécessaire. Sous WSL, les fichiers Windows se trouvent dans `/mnt/c/Users/...`. Prévoir de l’espace pour les archives, les données décompressées et Docker. Les identifiants Providence sont transmis séparément. Le script ne remplace pas une installation existante.

## Démarrer et arrêter

Dans le dossier du dépôt, avec Docker Desktop ouvert :

```sh
docker compose up -d  # démarrer
docker compose stop   # arrêter sans effacer les données
```

- Gestion des notices : http://localhost:8082/
- Consultation du catalogue : http://localhost:8081/
- Demandes de test : http://localhost:8025/ — aucun courriel n’est envoyé.

Les notices et images restent sur l’ordinateur et ne sont pas incluses dans Git. Pour les sauvegarder, fermer les sessions de saisie puis exécuter `./docker/backup.sh` et conserver la sauvegarde dans un espace privé et sur un autre support. Ne pas utiliser `docker compose down --volumes` : cette commande efface les données locales.
