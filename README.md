# ArchIPHES · CollectiveAccess local

Prototype local destiné à Maria Guillen, à valider sur l’ordinateur de Brice. Les fichiers de pilotage se trouvent dans [le dossier du projet](../../README.md).

## Démarrer

- Ouvrir Docker Desktop, puis exécuter `docker compose up -d` depuis ce dossier.
- Catalogue public local : <http://localhost:8081/>.
- Administration Providence : <http://localhost:8082/> ; les identifiants sont dans le fichier local `.env`, à ne pas partager.
- Arrêter les services avec `docker compose stop` ; les données sont conservées. Pour appliquer une modification de code : `docker compose up -d --build`.

## Gérer une photographie

- Dans Providence, ouvrir sa notice. Le champ **Accès à l’image** propose : image sur demande ; SD visible et HD sur demande ; HD libre.
- Le champ interne **Vérification de la notice** indique « À vérifier » ou « Vérifiée ». Maria le modifie après contrôle des métadonnées ; il n’apparaît pas sur le site public.
- Les notices photographiques existantes ont été initialisées en HD libre et « À vérifier ». La notice technique README reste privée.
- Les demandes sont destinées à `mguillen@iphes.cat`. **En local, Mailpit intercepte les formulaires : aucun courriel ne part vers Internet.** L’interface de test est <http://localhost:8025/>. Ne pas configurer d’envoi réel ni envoyer de courriel sans ordre explicite de Brice.
- Les TIFF sont affichés en JPEG à leur résolution d’origine et restent téléchargeables dans leur format original. Aucun filigrane n’est ajouté.

## Sauvegarde et prudence

- Fermer les sessions de saisie, puis exécuter `./docker/backup.sh` : le script copie la base, les médias et les identifiants locaux, puis vérifie les archives. Les volumes Docker ne sont pas inclus dans le dossier du projet.
- Tester une sauvegarde avec `./docker/verify-restore.sh CHEMIN_DU_DOSSIER` : la base et les médias sont restaurés dans des ressources Docker temporaires isolées, puis leur contenu est compté. Le catalogue actif reste intact.
- Pour remplacer une installation par une sauvegarde, conserver d’abord une copie de l’état actuel et préparer la restauration séparément. Les archives contiennent des données et des identifiants sensibles : limiter leur accès et conserver une copie sur un autre support.
- Une sauvegarde antérieure à la migration se trouve dans `../../90_Archives/Sauvegardes_techniques/avant_acces_et_revue/`. Elle contient des données de travail : protéger son accès et en conserver une copie sur un autre support.
- Le script historique `seed-archiphes.php` réécrit des métadonnées de démonstration ; il est désactivé par défaut et ne doit pas être utilisé pour la gestion courante.
- Ne pas utiliser `docker compose down --volumes` : cette commande supprime la base et les médias locaux.

## Vérification

- `npm run test:ui` lance les tests publics. Les tests des trois modes nécessitent une copie de test et sont désactivés par défaut pour éviter toute modification du catalogue.
- Tester aussi les champs dans Providence, les accès directs aux médias et le formulaire intercepté par Mailpit avant de valider une modification.
