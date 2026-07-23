# Prototype CollectiveAccess — archives photographiques IPHES-CERCA

Installation locale de Providence 2.0.11 sous PHP 8.4 destinée à l’évaluation
de CollectiveAccess. Le service écoute uniquement sur l’ordinateur local.

## Démarrage

1. Ouvrir Docker Desktop.
2. Dans ce dossier, exécuter `docker compose up -d`.
3. Ouvrir <http://localhost:8080/install>.

Le prototype installé utilise le profil `[Example] Visual resources
collection`. Les identifiants administrateur générés lors de l’installation
sont conservés dans le fichier local `.env`, exclu de Git.

Après l'installation, Providence est accessible à
<http://localhost:8080/>.

## Site public Pawtucket2

Pawtucket2 2.0.11 est connecté à la même base et aux mêmes médias que
Providence. Il démarre avec le reste de l'environnement :

1. Exécuter `docker compose up -d --build`.
2. Ouvrir <http://localhost:8081/>.

L'installation contient 13 notices : 12 photographies munies d'un média et
une notice technique `README`, maintenue privée. Les photographies forment
deux lots de test :

- les cinq notices historiques `353…` utilisent un aperçu public de 1 600 px
  avec le filigrane `© IPHES-CERCA`; leur HD est réservée aux utilisateurs
  ayant le rôle `Membre IPHES-CERCA`;
- les sept notices importées `2026-07-06…` conservent un téléchargement HD
  public.

Les fichiers `original` ne sont jamais servis directement par Apache sur le
site public. Ils ne peuvent être obtenus qu'en passant par le contrôleur de
téléchargement, qui applique la politique `restricted` ou `open_hd`.

Sur les notices restreintes, le bouton **Request the HD image** ouvre un
formulaire destiné à `archiphes@iphes.cat`. En local, les messages sont
interceptés par Mailpit et consultables sur <http://localhost:8025/>; aucun
courriel de test n'est expédié sur Internet.

Seules les notices et représentations marquées comme accessibles au public
dans Providence sont publiées par Pawtucket2. Le site public utilise le thème
dédié `archiphes`.

### Initialiser le contenu Archiphes

Après l'import des photographies de test, reconstruire Providence puis
exécuter le script de peuplement idempotent et générer les aperçus publics :

```sh
docker compose build providence
docker compose up -d providence
docker compose exec -T providence php support/bin/seed-archiphes.php
docker compose exec -T providence php support/bin/caUtils reprocess-media \
  --versions=archiphes_public --object_ids=1,2,3,4,5 \
  --kinds=ca_object_representations
docker compose exec -T providence php support/bin/caUtils rebuild-search-index \
  --tables=ca_objects,ca_collections,ca_places
```

Le script crée la collection `Atapuerca Archive`, ajoute les métadonnées de
démonstration et retire la notice `README` du site public. Il peut être relancé
sans créer de doublons.

Après une modification du thème public, reconstruire et recréer Pawtucket :

```sh
docker compose up -d --build --force-recreate pawtucket
```

Le filtre anti-robot de Pawtucket est désactivé dans ce prototype local, car
Docker présente toutes les requêtes de l'ordinateur avec la même adresse IP.
Le service reste limité à `127.0.0.1`. Pour tester le filtre, définir
`CA_BAN_HAMMER_ENABLED=1` dans `.env`, puis reconstruire le service Pawtucket.

## Arrêt et redémarrage

- Arrêt : `docker compose stop`
- Redémarrage : `docker compose start`
- État : `docker compose ps`
- Journaux Providence : `docker compose logs -f providence`
- Journaux Pawtucket2 : `docker compose logs -f pawtucket`

Les données restent conservées après un arrêt.

## Import du premier échantillon

1. Copier 10 à 30 fichiers de test dans `test-photos/`.
2. Dans Providence, ouvrir **Importer > Médias**.
3. Sélectionner le dossier `iphes-test`.
4. Créer une nouvelle notice par fichier et utiliser le nom sans extension
   comme identifiant.
5. Créer un ensemble nommé `Échantillon IPHES — test 1`.
6. Définir les notices et représentations comme non accessibles au public.
7. Ne pas sélectionner l’option de suppression des médias après import.

## Remise à zéro

La commande suivante supprime la base et les médias du prototype :

`docker compose down --volumes`

Elle ne touche pas aux fichiers placés dans `test-photos/`, mais ne doit être
utilisée que pour recommencer entièrement le test.
